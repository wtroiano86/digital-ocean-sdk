# DigitalOcean for Laravel

Use DigitalOcean from Laravel 13 on PHP 8.5. The [API index](API.md) covers 1,014 operations in 94 resource groups from the [DigitalOcean API specification](https://api-engineering.nyc3.cdn.digitaloceanspaces.com/spec-ci/DigitalOcean-public.v2.yaml). The package uses Laravel's HTTP client, container, package discovery and test fakes.

## Guides

- [Laravel integration](docs/laravel.md) covers client injection, tenant-specific tokens, DNS records, pagination and action status.
- [Testing with Pest](docs/testing.md) shows how to check outbound requests, input validation and rate limits without a live token.
- [Laravel Boost](docs/boost.md) explains how to install the package guideline and the `digitalocean-api` and `digitalocean-testing` skills.
- [API reference](API.md) lists every resource method and links to request classes.
- [Changelog](CHANGELOG.md) records release compatibility and upgrade notes.

## Installation

The SDK requires PHP 8.5.x with `mbstring`. Once your Composer repository provides the v1 release, install it in your Laravel 13 application with the following command.

```sh
composer require 'wtroiano/digital-ocean-sdk:^1.0'
```

Laravel discovers the service provider automatically. [Configure the token](#configuration) before making a request.

### Install from a checkout

The SDK requires individual Illuminate 13 components. A Laravel application already provides them. Testbench pulls in the full framework for package development.

From a Laravel app next to this directory, run the following commands. Adjust the relative path if needed.

```sh
composer config repositories.digitalocean path ../digital-ocean-sdk
composer require 'wtroiano/digital-ocean-sdk:@dev'
```

## Configuration

Set `DIGITALOCEAN_TOKEN` in the application's environment. The HTTP timeout defaults to 30 seconds and can be changed with `DIGITALOCEAN_TIMEOUT`. Rebuild the application's config cache after changes if it uses one. To customize the config file, run `php artisan vendor:publish --tag=digitalocean-config`.

## Read resources

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Support\Pagination;

$result = DigitalOcean::droplets()->list(perPage: 20, page: 1, tagName: 'web');
$droplets = $result->json()['droplets'];
$remaining = $result->http->header('RateLimit-Remaining');

$names = Pagination::items('droplets', fn (int $page) =>
    DigitalOcean::droplets()->list(perPage: 100, page: $page)
)->pluck('name')->take(200)->all();
```

Inject `WTroiano\DigitalOcean\Client` into a controller or job handler to use `$client->account()->get()`. The facade and injected client share the same singleton. For a different account or an inference key, construct a separate client with `new Client($token, app(\Illuminate\Http\Client\Factory::class))`.

Each operation makes one request. For numbered collections, `Pagination::items()` starts at page 1 and increments the page while `links.pages.next` is present. For cursor APIs use the relevant method parameters directly.

## Create a Droplet

This example provisions a billable resource when run against a real account.

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Requests\Droplets\DropletSingleCreate;

$result = DigitalOcean::droplets()->create(new DropletSingleCreate(
    name: 'web-01',
    size: 's-1vcpu-1gb',
    image: 'ubuntu-24-04-x64',
    region: 'nyc3',
    tags: ['web'],
));
$id = $result->json()['droplet']['id'];
```

Use the index to find each operation's signature and request classes. Omitted fields stay absent. Explicit nulls are sent where supported. List element types and enum values are documented in PHPDoc.

### Validation

At dispatch the SDK validates path parameters, the merged query and headers, and typed JSON and form payloads against the [generated request schemas](resources/schemas/requests.schema). Bounds, enum values, patterns, list members and cross-field rules are checked before HTTP. Catch `InvalidArgumentException` for a rejected request. For example, a Droplet list accepts `perPage` from 1 through 200, `page` from 1, and either a tag filter or name/type filters. Previously rejected-by-server inputs can now fail locally. The public method signatures are unchanged.

Raw body overrides, binary streams and YAML bypass structured body checks. OpenAPI format annotations and service-specific rules such as region availability remain the service's responsibility. The generator handles three upstream inconsistencies. Uptime checks omit the undefined required `method`, Logtail omits the undefined required `endpoint`, and tagged Droplet actions select the overlapping snapshot branch by `type`.

A 202 response means the request was accepted and work may still be in progress.

## Responses and failures

`json()` returns decoded associative data, or null for an empty response. Invalid JSON throws `JsonException`. Access the Laravel response via `$result->http` for status, headers, text and binary content. Pass `options: new \WTroiano\DigitalOcean\Http\RequestOptions(stream: true)` and read `$result->http->toPsrResponse()->getBody()` for streams. Options also support extra headers, query values and raw payloads.

Catch `WTroiano\DigitalOcean\Exceptions\ApiException` for non-2xx responses. Inspect `$e->response`, `$e->errorCode`, `$e->apiMessage` and `$e->requestId`. For a 429 inspect the Retry-After header before rescheduling a job. Redirects and automatic retries are disabled. Network failures propagate as Laravel connection exceptions.

Agent inference takes a bare hostname ending in `.agents.do-ai.run`. Pass only the trusted presigned HTTPS URL from the batch file creation response to `inference()->uploadBatchFile()`. The SDK omits its token on that request. Avoid adding authorization via global middleware.

## Test in a Laravel application

```php
use Illuminate\Support\Facades\Http;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

config(['digitalocean.token' => 'test-token']);
Http::preventStrayRequests();
Http::fake(['api.digitalocean.com/v2/account' => Http::response(['account' => ['uuid' => 'example']])]);
$account = DigitalOcean::account()->get()->json()['account'];
Http::assertSentCount(1);
```

## Source layout

[Client](src/Client.php) is the entry point for dependency injection. The [Laravel facade](src/Facades/DigitalOcean.php) resolves the same client through the [service provider](src/Providers/DigitalOceanServiceProvider.php).

| Directory | Contents |
| --- | --- |
| `src/Facades` | Laravel's `DigitalOcean` facade |
| `src/Providers` | Package discovery, container bindings and configuration publishing |
| `src/Http` | [Transport](src/Http/Transport.php), [request options](src/Http/RequestOptions.php) and [response](src/Http/Response.php) |
| `src/Exceptions` | [API errors](src/Exceptions/ApiException.php) |
| `src/Data` and `src/Enums` | Request field serialization and the omitted-value marker |
| `src/Support` | [Pagination](src/Support/Pagination.php) and backwards-compatible class aliases |
| `src/Generated` | Product-specific resources, typed requests and client accessors |

The [API index](API.md) links each resource to its implementation. For example, [Droplets](src/Generated/Compute/Resources/Droplets.php) and [DropletSingleCreate](src/Generated/Compute/Requests/Droplets/DropletSingleCreate.php) live under Compute.

### Upgrading from the earlier layout

For a path repository, run `composer update wtroiano/digital-ocean-sdk` in the application to refresh Composer metadata and Laravel package discovery. The client, facade and generated public imports are unchanged. Previous root-level imports for the provider, exception, options, response, pagination, fields and omitted marker remain available as aliases. Use the new namespaces for new code. Reflection and serialized class names can show the new names.

## Development

Handwritten classes use PSR-4 under `WTroiano\DigitalOcean`. Composer classmaps the generated tree to keep the existing resource and request namespaces independent of product folders. Run `composer dump-autoload` after adding or moving generated classes.

Run `composer install`, then `composer test` with coverage enabled. Run `composer test:docs` to check guide links, skill metadata and PHP examples with Laravel HTTP fakes. The release checks use `composer test:release`. Run `python3 tests/Checks/check-distribution.py --consumer` inside the PHP environment for an isolated installation of the archive. The smoke test uses the archived Composer metadata and an unpublished fixture version. It first tests the client with standalone Illuminate components, then installs Laravel to verify discovery and facade calls, and finally installs Boost to check guideline rendering and skill copying. Set `SDK_SCRATCH` to a mounted scratch directory when needed.

The generator in `scripts/` and the raw specification in `openapi/` are local maintainer files. Fresh checkouts use the generated PHP, [validation schema](resources/schemas/requests.schema) and test fixtures in `tests/Fixtures/`. When regenerating locally, run `python3 scripts/generate.py` followed by `python3 scripts/generate.py --check`. Review changes to method signatures and update contract assertions before release. See the [DigitalOcean API reference](https://docs.digitalocean.com/reference/api/) for service documentation. The upstream contract is licensed under [Apache 2.0](resources/schemas/LICENSE).

## License

The SDK is proprietary. The [Apache 2.0 license](resources/schemas/LICENSE) and [attribution](resources/schemas/NOTICE) cover the upstream DigitalOcean specification used to generate the SDK.
