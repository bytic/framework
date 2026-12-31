<?php

declare(strict_types=1);

namespace Nip\Framework;

use Nip\Application\Application as BaseApplication;
use Nip\Application\Bootstrap\Bootstrapers\HandleExceptions;
use Nip\Framework\Bootstrap\LogErrors;

/**
 * The application with everything of the framework switched on: the service providers of the installed
 * packages, the folders of a Symfony application, and PHP errors in the log.
 */
class Application extends BaseApplication
{
    /**
     * The code of the application: src/, as in Symfony, or application/ in projects that have it.
     */
    public function path()
    {
        $path = parent::path();

        return is_dir($path) ? $path : $this->basePath() . DIRECTORY_SEPARATOR . 'src';
    }

    /**
     * The messages: translations/, as in Symfony, or resources/lang/ in projects that have it.
     */
    public function langPath()
    {
        $path = parent::langPath();

        return is_dir($path) ? $path : $this->basePath() . DIRECTORY_SEPARATOR . 'translations';
    }

    /**
     * Used when the configuration has no app.providers.
     */
    public function getGenericProviders()
    {
        return DefaultProviders::all();
    }

    protected function getDefaultBootstrappers()
    {
        $bootstrappers = [];
        foreach (parent::getDefaultBootstrappers() as $bootstrapper) {
            $bootstrappers[] = $bootstrapper;
            if ($bootstrapper === HandleExceptions::class) {
                $bootstrappers[] = LogErrors::class;
            }
        }

        return $bootstrappers;
    }
}
