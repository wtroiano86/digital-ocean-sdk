# Using DigitalOcean in a Laravel application

[Installation](../README.md#installation) · [API index](../API.md) · [Testing](testing.md) · [Laravel Boost](boost.md)

## Configure the client

The service provider reads [config/digitalocean.php](../config/digitalocean.php) when Laravel first resolves `WTroiano\DigitalOcean\Client`. The facade resolves that same singleton.

| Environment variable | Laravel key | Expected value |
| --- | --- | --- |
| `DIGITALOCEAN_TOKEN` | `digitalocean.token` | A nonempty token for the intended account |
| `DIGITALOCEAN_TIMEOUT` | `digitalocean.timeout` | Positive integer seconds, default 30 |

Keep the real token in the application's secret store or environment. To change the mapping, publish the config with `php artisan vendor:publish --tag=digitalocean-config`. Refresh cached configuration and restart long-lived workers after rotating a token.

For a read-only check, use the [account endpoint](reference/Account.md#account-get) in a booted Laravel application. Return just the identifier to avoid dumping the account's full response.

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;

$uuid = DigitalOcean::account()->get()->json()['account']['uuid'];
```

## Inject the client

Laravel can resolve this class without a custom binding. It reads all A records for a domain across numbered pages, preserving the type filter on each request.

```php
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Support\Pagination;

final readonly class DomainAddresses
{
    public function __construct(private Client $client) {}

    /** @return list<string> */
    public function forDomain(string $domain): array
    {
        return Pagination::items('domain_records', fn (int $page) =>
            $this->client->domains()->listRecords(
                domainName: $domain,
                type: 'A',
                perPage: 100,
                page: $page,
            )
        )->pluck('data')->values()->all();
    }
}

$addresses = app(DomainAddresses::class)->forDomain('example.com');
```

The helper returns a lazy collection. Calling `all()` consumes every page. For a preview use `take(10)` before `all()`. For large imports process items with `each()`. The first argument must match the JSON collection key. An unexpected shape throws `UnexpectedValueException`.

## Use a different account

After authorizing the tenant and looking up its token, create a client for that operation. Pass the resolved token as `$tenantToken`. The default binding remains unchanged, including in long-lived workers.

```php
use Illuminate\Http\Client\Factory;
use WTroiano\DigitalOcean\Client;

$tenant = new Client(token: $tenantToken, http: app(Factory::class), timeout: 15);
$tenantUuid = $tenant->account()->get()->json()['account']['uuid'];
```

In queued jobs, store an account identifier and retrieve credentials when handling the job. Avoid serializing tokens or an SDK client.

## Find the request type

Start with the HTTP path in the [API index](../API.md). For example, `POST /v2/domains/{domain_name}/records` maps to [domains()->createRecord()](reference/Domains.md#domains-createrecord). Choose [DomainRecordA](../src/Generated/Networking/Requests/Domains/DomainRecordA.php) for an A record. Read the namespace and constructor from the linked file. The `Generated/Networking` directory is only a source location.

The following call **changes DNS**. The address is reserved for documentation. Use an authorized zone and an appropriate address for a real change, or [fake the request](testing.md).

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordA;

$created = DigitalOcean::domains()->createRecord(
    domainName: 'example.com',
    body: new DomainRecordA(type: 'A', name: 'web', data: '192.0.2.10', ttl: 300),
);
$recordId = $created->json()['domain_record']['id'];
```

Use typed objects for nested fields and ordinary lists for repeated values. Leave optional fields out when the API should choose the default. Explicit `false`, `0` and permitted `null` values survive serialization. See the [validation rules](../README.md#validation) for raw bodies and service-side limits.

## Track an asynchronous change

If an operation returns an action, retain its `action.id` alongside the account and resource ID. For Droplet creation, inspect the returned `links.actions` for the relevant action ID. Use that ID for [actions()->get()](reference/Actions.md#actions-get).

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;

$action = DigitalOcean::actions()->get(actionId: $actionId)->json()['action'];
$status = $action['status'];
```

On `in-progress`, schedule a delayed status check with a deadline. On `completed`, read the resource if you need its final state. On `errored`, record the action ID and stop. Separate the submission job from status checks to avoid repeating a billable write.

## Handle responses and errors

| Outcome | What to inspect | Application behavior |
| --- | --- | --- |
| 2xx | `$result->http->status()` and `$result->json()` | An empty body decodes to null. A 202 can indicate pending work. |
| Invalid input | `InvalidArgumentException` or `TypeError` | Correct the input before retrying. |
| Non-2xx | `WTroiano\DigitalOcean\Exceptions\ApiException` | Use `getCode()` for the HTTP status, `errorCode` for the API identifier and `requestId` for support. |
| 429 | `$e->response->header('Retry-After')` | If present, honor the delay within your retry budget. |
| Network failure | `Illuminate\Http\Client\ConnectionException` | An earlier write may have succeeded. Reconcile its outcome before resubmitting. |
| Invalid JSON | `JsonException` from `json()` | Check the expected response format and content type. |

For a binary download use `WTroiano\DigitalOcean\Http\RequestOptions(stream: true)` as the operation's `options` argument. Read `$result->http->toPsrResponse()->getBody()` in chunks. Calling `json()` consumes the response as JSON.
