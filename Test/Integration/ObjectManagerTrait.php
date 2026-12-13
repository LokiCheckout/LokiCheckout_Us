<?php declare(strict_types=1);

namespace LokiCheckout\Us\Test\Integration;

use Magento\TestFramework\Helper\Bootstrap;

trait ObjectManagerTrait
{
    /**
     * @template T of object
     * @param class-string<T> $className
     * @return T
     */
    private function get(string $className): object
    {
        $object = Bootstrap::getObjectManager()->get($className);
        self::assertInstanceOf($className, $object);

        return $object;
    }
}
