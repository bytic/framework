# Changelog
All notable changes to this project will be documented in this file, in reverse chronological order by release.

## 2.1.0

### Added
- `Nip\Framework\Application`: the folders of a Symfony application, the default service providers, and PHP errors in the log
- `Nip\Framework\DefaultProviders`: the service providers of the installed packages

### Changed
- Requires PHP 8.2 and the releases of the packages that are built on Symfony components

## 1.0.0
### Deprecated
- rename all occurrences of DATE_DB

## 0.9.3 

### Deprecated
- rename all Nip_Locale -> Nip\locale()

## 0.0.3 

### Changed
- Make Nip_Collection extend Nip\Collection

## 0.0.2 

### Added
- AutoLoaderServiceProvider
- DispatcherServiceProvider
- RouterServiceProvider

### Changed
- Make Request extend Symfony Request

### Deprecated
- rename all Autoloader -> AutoLoader.
- rename Application dispatch() -> handleRequest().
- rename Application preDispatch() -> preHandleRequest().
- rename Application postDispatch() -> postDispatch().

### Removed
- FrontController

### Fixed
- Nothing.