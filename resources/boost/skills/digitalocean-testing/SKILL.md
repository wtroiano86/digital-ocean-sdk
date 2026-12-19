---
name: digitalocean-testing
description: Write or debug offline Laravel tests for wtroiano/digital-ocean-sdk using Http fakes. Use for query and payload mapping, pagination, local validation, API failures, and preventing unintended cloud requests.
---

# Test a Laravel DigitalOcean integration

Use a Laravel test case with the SDK service provider loaded. Set a fixture token before the application first resolves the SDK singleton. Fake Laravel's HTTP client so the test exercises the real SDK method, serialization and response handling.

```php
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

config(['digitalocean.token' => 'fixture-token']);
Http::preventStrayRequests();
Http::fake([
    'api.digitalocean.com/v2/droplets*' => Http::response([
        'droplets' => [['id' => 42, 'name' => 'web-01']],
    ]),
]);

$result = DigitalOcean::droplets()->list(perPage: 5, tagName: 'web');
expect($result->json()['droplets'][0]['id'])->toBe(42);
Http::assertSent(fn (Request $request): bool =>
    $request->method() === 'GET'
    && $request->url() === 'https://api.digitalocean.com/v2/droplets?per_page=5&tag_name=web'
    && $request->hasHeader('Authorization', 'Bearer fixture-token')
);
Http::assertSentCount(1);
```

For writes, assert the outgoing wire keys and values against a hand-written expectation. Distinguish absence from explicit null with `array_key_exists`. Check false and zero independently of omission. Use the [DigitalOcean API reference](https://docs.digitalocean.com/reference/api/) for representative response envelopes.

For rejected requests, paginated reads and retry scenarios, use [Failure and pagination cases](references/cases.md). Keep credentials synthetic and network access disabled.
