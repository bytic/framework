<?php

declare(strict_types=1);

namespace Nip\Framework\Tests;

use Nip\Database\DatabaseServiceProvider;
use Nip\Framework\DefaultProviders;
use Nip\Tests\AbstractTest;

class DefaultProvidersTest extends AbstractTest
{
    public function testAllProvidersExistAndCanBeCreated(): void
    {
        $constant = (new \ReflectionClass(DefaultProviders::class))->getConstant('PROVIDERS');
        self::assertSame($constant, DefaultProviders::all(), 'A provider of an installed package was renamed');

        foreach (DefaultProviders::all() as $provider) {
            self::assertIsArray((new $provider())->provides(), $provider);
        }
    }

    public function testWithAddsAndRemoves(): void
    {
        $providers = DefaultProviders::with([\stdClass::class], [DatabaseServiceProvider::class]);

        self::assertSame(\stdClass::class, end($providers));
        self::assertNotContains(DatabaseServiceProvider::class, $providers);
        self::assertCount(count(DefaultProviders::all()), $providers);
        self::assertTrue(array_is_list($providers));
    }
}
