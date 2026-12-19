# Changelog

## 1.0.0 (unreleased)

First stable release of `wtroiano/digital-ocean-sdk` for PHP 8.5 and Laravel 13.

### Added

- [1,014 DigitalOcean API operations](API.md) across 94 resource groups, with typed requests and local validation for structured inputs.
- A Laravel service provider, injectable client, and `DigitalOcean` facade with configurable token and timeout.
- Lazy pagination for numbered pages, per-request options, and access to response headers and API error details.
- [Laravel integration examples](docs/laravel.md), [offline testing guidance](docs/testing.md), and optional [Laravel Boost guidelines and skills](docs/boost.md).

### Upgrading from a development checkout

Replace the local path repository and development constraint with the released package once it is available from your Composer repository. See the [installation guide](README.md#installation). Existing root-level class aliases remain available. Invalid structured inputs can raise `InvalidArgumentException` before an HTTP request is sent.
