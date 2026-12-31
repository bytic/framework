# ByTIC Framework

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/framework.svg?style=flat-square)](https://packagist.org/packages/bytic/framework)
[![Latest Stable Version](https://poser.pugx.org/bytic/framework/v/stable)](https://packagist.org/packages/bytic/framework)
[![Latest Unstable Version](https://poser.pugx.org/bytic/framework/v/unstable)](https://packagist.org/packages/bytic/framework)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/framework.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/framework)
[![StyleCI](https://styleci.io/repos/58126876/shield?branch=master)](https://styleci.io/repos/58126876)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/framework.svg?style=flat-square)](https://packagist.org/packages/bytic/framework)

All the packages of a ByTIC application, set up to work together on Symfony components.

```bash
composer require bytic/framework symfony/runtime
```

## Application

```php
namespace App;

class Application extends \Nip\Framework\Application
{
}
```

The class works like `Nip\Application\Application`, with these differences:

| | `Nip\Framework\Application` |
|---|---|
| Code | `src/`, or `application/` if the project has that folder |
| Messages | `translations/`, or `resources/lang/` if the project has that folder |
| Service providers | `DefaultProviders::all()`, if the configuration has no `app.providers` |
| PHP errors and deprecations | also written to the `log` service |

Both classes stay available, so existing applications do not have to change.
The front controller, the kernel and Symfony bundles are described in
[bytic/application](https://github.com/bytic/application).

## Service providers

`DefaultProviders` lists the providers that most applications need. It skips packages that are not installed.

```php
// config/app.php
use Nip\Framework\DefaultProviders;

return [
    // the default ones and your own, without the mailer
    'providers' => DefaultProviders::with(
        [App\AppServiceProvider::class],
        [Nip\Mail\MailServiceProvider::class]
    ),
];
```

The providers of bytic/logger, bytic/debug, bytic/debugbar and bytic/money are not in the list. Add them if you use
them. An application with Symfony's MonologBundle does not need the one of bytic/logger.
