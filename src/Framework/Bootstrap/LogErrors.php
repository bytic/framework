<?php

declare(strict_types=1);

namespace Nip\Framework\Bootstrap;

use Nip\Application\Application;
use Nip\Application\Bootstrap\Bootstrapers\AbstractBootstraper;
use Symfony\Component\ErrorHandler\ErrorHandler;

/**
 * Sends PHP errors and deprecations to the "log" service, as Symfony does. The error handler that
 * HandleExceptions registers has no logger, so it would print them.
 */
final class LogErrors extends AbstractBootstraper
{
    public function bootstrap(Application $app): void
    {
        $handler = set_error_handler(static fn () => false);
        restore_error_handler();

        if (is_array($handler) && $handler[0] instanceof ErrorHandler && $app->getContainer()->has('log')) {
            $handler[0]->setDefaultLogger($app->getContainer()->get('log'), E_ALL, true);
        }
    }
}
