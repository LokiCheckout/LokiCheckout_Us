<?php declare(strict_types=1);

namespace LokiCheckout\Us\Test\Integration\Layout;

use Loki\Components\Config\XmlConfig;
use Loki\Components\Util\Controller\LayoutLoader;
use LokiCheckout\Core\ViewModel\CheckoutState;
use LokiCheckout\Us\Test\Integration\ObjectManagerTrait;
use Magento\Checkout\Model\Session;
use Magento\Csp\Helper\CspNonceProvider;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\LayoutInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Test\Fixture\GuestCart;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
#[DataFixture(GuestCart::class, as: 'cart')]
#[Config('loki_checkout/general/theme', 'default', 'store', 'default')]
final class ZipCodeMaskTest extends TestCase
{
    use ObjectManagerTrait;

    public function testOnlyShippingUsesUsMask(): void
    {
        $layout = $this->loadCheckout('US', 'DE');
        $this->assertPostcode($layout, 'shipping', true);
        $this->assertPostcode($layout, 'billing', false);
    }

    public function testOnlyBillingUsesUsMask(): void
    {
        $layout = $this->loadCheckout('DE', 'US');
        $this->assertPostcode($layout, 'shipping', false);
        $this->assertPostcode($layout, 'billing', true);
    }

    #[Config('csp_utilities/settings/inline_script_mode', 'nonce', 'store', 'default')]
    public function testCheckoutAuthorizesZipMaskScript(): void
    {
        $layout = $this->loadCheckout('US', 'US');
        $name = 'loki-checkout-us.script.component-extender.zip-code-mask';
        self::assertSame('loki-components.script.component-extender', $layout->getParentName($name));
        $html = $layout->renderElement($name);
        $nonce = $this->get(CspNonceProvider::class)->generateNonce();
        self::assertStringContainsString('<script nonce="' . $nonce . '"', $html);
        self::assertStringContainsString("LokiComponentExtender.extend('LokiCheckoutComponent', 'ZipCodeMaskMixin'", $html);
    }

    private function assertPostcode(LayoutInterface $layout, string $address, bool $isUs): void
    {
        $name = 'loki-checkout.' . $address . '.address.postcode';
        $block = $layout->getBlock($name);
        self::assertInstanceOf(AbstractBlock::class, $block, $name);
        $attributes = (array)$block->getData('field_attributes');
        self::assertSame($isUs, ($attributes['x-mask:dynamic'] ?? null) === 'zipCodeMask', $name);

        $definitions = $this->get(XmlConfig::class)->getComponentDefinitions();
        self::assertContains('postcode', $definitions[$name]->getValidators(), $name);
    }

    private function loadCheckout(string $shipping, string $billing): LayoutInterface
    {
        $cart = DataFixtureStorageManager::getStorage()->get('cart');
        self::assertInstanceOf(Quote::class, $cart);
        $cart->getShippingAddress()->setCountryId($shipping);
        $cart->getBillingAddress()->setCountryId($billing);
        $state = $this->get(CheckoutState::class);
        $state->setQuote($cart);
        $quoteId = $cart->getId();
        self::assertIsNumeric($quoteId);
        $state->setQuoteId((int)$quoteId);
        $this->get(Session::class)->replaceQuote($cart);

        return $this->get(LayoutLoader::class)->load(['checkout_index_index'], [], true);
    }
}
