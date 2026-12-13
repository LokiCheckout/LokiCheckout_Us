<?php declare(strict_types=1);

namespace LokiCheckout\Us\Test\Eris;

use Eris\Generators;
use Eris\TestTrait;
use Magento\Framework\View\Element\Template;
use PHPUnit\Framework\TestCase;

final class ZipCodeMaskTest extends TestCase
{
    use TestTrait;

    public function testPostcodeDataCannotChangeTheInlineScript(): void
    {
        $script = $this->render('');
        self::assertStringContainsString('zipCodeMask', $script);
        $this->forAll(Generators::string())->then(function (string $postcode) use ($script): void {
            self::assertSame($script, $this->render($postcode));
        });
    }

    private function render(string $postcode): string
    {
        $block = $this->createStub(Template::class);
        $block->method('getData')->willReturn($postcode);
        ob_start();
        try {
            include __DIR__ . '/../../view/frontend/templates/script/component-extender/zip-code-mask.phtml';
            return (string)ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
