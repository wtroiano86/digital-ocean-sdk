# Testing DigitalOcean integrations

[Laravel integration guide](laravel.md) · [API index](../API.md) · [Boost testing skill](../resources/boost/skills/digitalocean-testing/SKILL.md)

These Pest examples run in a Laravel application test case. Use a fresh application for each test. Set a dummy token before first resolving the client. `Http::preventStrayRequests()` makes an unexpected URL fail locally.

## Verify the outgoing request

Assert both the PHP result and the actual request. Here the SDK translates `tagName` into `tag_name`, encodes a space, and sends the configured bearer token.

```php
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

it('reads the first page of tagged Droplets', function (): void {
    config(['digitalocean.token' => 'fixture-token']);
    Http::preventStrayRequests();
    Http::fake([
        'api.digitalocean.com/v2/droplets*' => Http::response([
            'droplets' => [['id' => 42, 'name' => 'web-01']],
        ]),
    ]);

    $page = DigitalOcean::droplets()->list(perPage: 10, page: 1, tagName: 'web pool');

    expect($page->json()['droplets'][0]['name'])->toBe('web-01');
    Http::assertSent(fn (Request $request): bool =>
        $request->method() === 'GET'
        && $request->url() === 'https://api.digitalocean.com/v2/droplets?per_page=10&page=1&tag_name=web%20pool'
        && $request->hasHeader('Authorization', 'Bearer fixture-token')
    );
    Http::assertSentCount(1);
});
```

For writes, compare `$request->data()` with expected API keys. Use `array_key_exists` to distinguish a missing property from a property set to null. For a larger sample, look up `components.examples.droplet_create_response.value` in the [published specification](https://api-engineering.nyc3.cdn.digitaloceanspaces.com/spec-ci/DigitalOcean-public.v2.yaml).

## Separate local rejection from an API failure

```php
use Illuminate\Support\Facades\Http;
use WTroiano\DigitalOcean\Exceptions\ApiException;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

it('rejects a conflicting filter before dispatch', function (): void {
    config(['digitalocean.token' => 'fixture-token']);
    Http::preventStrayRequests();
    Http::fake();

    expect(fn () => DigitalOcean::droplets()->list(tagName: 'web', type: 'gpus'))
        ->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
});

it('retains the request ID and rate limit delay', function (): void {
    config(['digitalocean.token' => 'fixture-token']);
    Http::preventStrayRequests();
    Http::fake([
        'api.digitalocean.com/v2/account' => Http::response(
            ['id' => 'too_many_requests', 'request_id' => 'req-42'],
            429,
            ['Retry-After' => '60'],
        ),
    ]);

    expect(fn () => DigitalOcean::account()->get())->toThrow(function (ApiException $e): void {
        expect($e->getCode())->toBe(429)
            ->and($e->requestId)->toBe('req-42')
            ->and($e->response->header('Retry-After'))->toBe('60');
    });
    Http::assertSentCount(1);
});
```

Use `Http::fakeSequence()` for multiple pages or action status changes. Assert the sequence stops on a terminal response. To exercise a connection failure use `Http::failedConnection()` and verify the application's retry decision.
