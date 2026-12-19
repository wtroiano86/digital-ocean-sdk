---
name: digitalocean-api
description: Implement DigitalOcean resource calls in Laravel using wtroiano/digital-ocean-sdk. Use for typed payloads, account selection, paginated reads, and tracking infrastructure actions.
---

# Integrate DigitalOcean resources

Find the verb and path in `vendor/wtroiano/digital-ocean-sdk/API.md`. Follow its link to the signature and request classes. Use the namespace declared in each file. For example, the Droplet creation type is `WTroiano\DigitalOcean\Requests\Droplets\DropletSingleCreate`.

Inject `WTroiano\DigitalOcean\Client` into a service or job handler. The facade resolves the same client. When a request needs a different account, build a separate client with the authorized token and Laravel's `Illuminate\Http\Client\Factory`. Keep tenant credentials out of the shared singleton and serialized jobs.

## Read a collection

Pass named arguments in PHP casing. Use the response envelope's collection key. For example, to read at most 50 tagged Droplets across numbered pages:

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Support\Pagination;

$ids = Pagination::items('droplets', fn (int $page) =>
    DigitalOcean::droplets()->list(perPage: 25, page: $page, tagName: 'web')
)->take(50)->pluck('id')->all();
```

Use this helper only for numbered pages with `links.pages.next`. For cursor-based operations pass the endpoint's own continuation parameter. Droplet tag filters exclude name and type filters.

## Send a change

Construct the request type declared by the method. Leave optional fields out to preserve omission. Pass explicit null only for a nullable field that should be cleared. Use `WTroiano\DigitalOcean\Http\RequestOptions` for per-request headers or streaming. A raw body replaces typed serialization and skips structured body checks.

Before implementing an asynchronous operation or a retry, read [Tracking a change](references/actions.md). For a code-only task, exercise writes with Laravel HTTP fakes. Do not provision, resize or delete live resources to verify the integration.
