<?php declare(strict_types=1);

namespace LokiCheckout\Us\Test\Integration;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Module\Manager;
use PHPUnit\Framework\TestCase;

final class ModuleTest extends TestCase
{
    use ObjectManagerTrait;

    public function testCheckoutModulesAreRegisteredAndEnabled(): void
    {
        $registrar = $this->get(ComponentRegistrar::class);
        $manager = $this->get(Manager::class);
        foreach (['LokiCheckout_Us', 'LokiCheckout_Core'] as $name) {
            self::assertNotNull($registrar->getPath(ComponentRegistrar::MODULE, $name));
            self::assertTrue($manager->isEnabled($name), $name);
        }
    }
}
