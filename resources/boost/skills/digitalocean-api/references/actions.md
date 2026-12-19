# Tracking a change

DigitalOcean distinguishes a resource ID from an action ID. A Droplet creation response can include a new `droplet.id` and action links under `links.actions`. A call to `dropletActions()->post()` returns an `action` envelope. Persist the action ID with its account and target resource before scheduling the next status check.

For a known action ID, use one read per check:

```php
use WTroiano\DigitalOcean\Facades\DigitalOcean;

$action = DigitalOcean::actions()->get(actionId: $actionId)->json()['action'];
$status = $action['status'];
```

- On `completed`, fetch the resource if the application needs its final state.
- On `errored`, stop and surface the failure. Retain the action ID for diagnosis.
- On `in-progress`, schedule a delayed check with an attempt limit and deadline. Stop on an unknown status and investigate.

A timeout after submitting a write leaves the outcome uncertain. Check the known action or reconcile the target before resubmitting. Avoid repeating a create operation on every job retry. A 429 may include `Retry-After`. Apply the delay within the job's retry budget.
