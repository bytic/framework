<?php

declare(strict_types=1);

namespace Nip\Framework;

/**
 * The service providers that most applications need, in the order in which they are added.
 *
 *     // config/app.php
 *     'providers' => DefaultProviders::with([App\AppServiceProvider::class]),
 */
final class DefaultProviders
{
    private const PROVIDERS = [
        \Nip\Inflector\InflectorServiceProvider::class,
        \Nip\Cache\CacheServiceProvider::class,
        \Nip\Config\ConfigServiceProvider::class,
        \ByTIC\Assets\AssetsServiceProvider::class,
        \ByTIC\EventDispatcher\EventServiceProvider::class,
        \Nip\Locale\LocaleServiceProvider::class,
        \Nip\I18n\TranslatorServiceProvider::class,
        \Bytic\Session\SessionServiceProvider::class,
        \Nip\FlashData\FlashServiceProvider::class,
        \Nip\Staging\StagingServiceProvider::class,
        \Nip\Mvc\MvcServiceProvider::class,
        \Nip\Dispatcher\DispatcherServiceProvider::class,
        \Nip\Router\RouterServiceProvider::class,
        \Nip\Router\RoutesServiceProvider::class,
        \Nip\Database\DatabaseServiceProvider::class,
        \ByTIC\Migrations\MigrationsServiceProvider::class,
        \Nip\Filesystem\FilesystemServiceProvider::class,
        \ByTIC\Auth\AuthServiceProvider::class,
        \Nip\Mail\MailServiceProvider::class,
    ];

    /**
     * Only the providers of installed packages.
     *
     * @return list<class-string>
     */
    public static function all(): array
    {
        return array_values(array_filter(self::PROVIDERS, 'class_exists'));
    }

    /**
     * The default providers without some of them, then the given ones.
     *
     * @param list<class-string> $providers
     * @param list<class-string> $without
     * @return list<class-string>
     */
    public static function with(array $providers, array $without = []): array
    {
        return array_values(array_unique(array_merge(array_diff(self::all(), $without), $providers)));
    }
}
