# Failure and pagination cases

Use a fresh Laravel test for each outcome. Configure the fixture token before resolving the client.

| Scenario | Fixture | Observable result |
| --- | --- | --- |
| Local validation | `droplets()->list(perPage: 201)` | `InvalidArgumentException` and `Http::assertNothingSent()` |
| Authorization denied | HTTP 403 with `id`, `message` and `request_id` | `WTroiano\DigitalOcean\Exceptions\ApiException` preserves the status and request ID |
| Rate limit | HTTP 429 with a `Retry-After` header | Read the header from the exception's `response`. The SDK sends one request. |
| Connection failure | `Http::failedConnection()` | `Illuminate\Http\Client\ConnectionException` propagates. Assert the application does not repeat an uncertain write. |
| Empty success | HTTP 204 with an empty body | `json()` returns null |
| Malformed JSON | HTTP 200 containing invalid JSON | Calling `json()` throws `JsonException` |

For pagination use two distinct results in `Http::fakeSequence()`. Give the first page a nonempty `links.pages.next` and omit it from the second. Assert no HTTP requests before collection iteration, then verify the two page numbers, original filters, item order and total request count. Test an early stop with `take(1)` to catch unnecessary requests.
