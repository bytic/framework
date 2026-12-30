<?php

declare(strict_types=1);

namespace Nip\Framework\Tests;

use Nip\Application\Bootstrap\Bootstrapers\HandleExceptions;
use Nip\Container\Container;
use Nip\Framework\Application;
use Nip\Framework\Bootstrap\LogErrors;
use Nip\Framework\DefaultProviders;
use Nip\Tests\AbstractTest;
use Psr\Log\AbstractLogger;
use Symfony\Component\ErrorHandler\ErrorHandler;

class ApplicationTest extends AbstractTest
{
    public function testFoldersOfSymfony(): void
    {
        $app = new Application(TEST_FIXTURE_PATH . '/symfony-app');

        self::assertSame(TEST_FIXTURE_PATH . '/symfony-app/src', $app->path());
        self::assertSame(TEST_FIXTURE_PATH . '/symfony-app/translations', $app->langPath());
    }

    public function testFoldersOfExistingProjects(): void
    {
        $app = new Application(TEST_FIXTURE_PATH . '/classic-app');

        self::assertSame(TEST_FIXTURE_PATH . '/classic-app/application', $app->path());
        self::assertSame(TEST_FIXTURE_PATH . '/classic-app/resources/lang', $app->langPath());
    }

    public function testDefaultProviders(): void
    {
        self::assertSame(DefaultProviders::all(), (new Application())->getGenericProviders());
    }

    public function testErrorsAreLoggedAfterTheErrorHandlerIsSet(): void
    {
        $app = new class () extends Application {
            public function bootstrappers(): array
            {
                return $this->getDefaultBootstrappers();
            }
        };
        $bootstrappers = $app->bootstrappers();

        self::assertSame(
            array_search(HandleExceptions::class, $bootstrappers, true) + 1,
            array_search(LogErrors::class, $bootstrappers, true)
        );
    }

    public function testErrorsGoToTheLog(): void
    {
        $logger = new class () extends AbstractLogger {
            public array $messages = [];

            public function log($level, $message, array $context = []): void
            {
                $this->messages[] = (string) $message;
            }
        };
        $app = new Application(TEST_FIXTURE_PATH . '/symfony-app');
        $app->setContainer(new Container());
        $app->getContainer()->set('log', $logger);

        $handler = new ErrorHandler();
        $handler->throwAt(0, true);
        set_error_handler([$handler, 'handleError']);
        try {
            (new LogErrors())->bootstrap($app);
            trigger_error('Old method', E_USER_DEPRECATED);
        } finally {
            restore_error_handler();
        }

        self::assertCount(1, $logger->messages);
        self::assertStringContainsString('Old method', $logger->messages[0]);
    }
}
