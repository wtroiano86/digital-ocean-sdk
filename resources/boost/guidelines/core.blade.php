## DigitalOcean for Laravel

- For `wtroiano/digital-ocean-sdk`, inject `WTroiano\DigitalOcean\Client` or use `WTroiano\DigitalOcean\Facades\DigitalOcean`. Both use the configured singleton. Set `DIGITALOCEAN_TOKEN` through the application's environment.
- Look up the exact resource method and typed request in the installed package's `API.md`. Use public namespaces from the PHP files. Product folders under `src/Generated` are not part of the namespace.
- Read JSON with `$result->json()` and HTTP status or headers with `$result->http`. An accepted action can still be running.
- Use the `digitalocean-api` skill for resource calls, pagination and asynchronous actions. Use `digitalocean-testing` for Laravel HTTP fakes, validation failures and API errors. Keep tests offline and live infrastructure changes within the user's authorization.
