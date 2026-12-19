<?php

declare(strict_types=1);

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Exceptions\ApiException;
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Fields;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Omitted;
use WTroiano\DigitalOcean\Providers\DigitalOceanServiceProvider;
use WTroiano\DigitalOcean\Requests\AgentInference\ChatCompletionRequest;
use WTroiano\DigitalOcean\Requests\Droplets\DropletSingleCreate;
use WTroiano\DigitalOcean\Requests\Insights\AlertRuleCreateRequest;
use WTroiano\DigitalOcean\Requests\Insights\AlertRuleCreateRequestSpec;
use WTroiano\DigitalOcean\Requests\Insights\AlertThresholds;
use WTroiano\DigitalOcean\Requests\Insights\EmailNotificationConfig;
use WTroiano\DigitalOcean\Requests\Insights\MetricsQuery;
use WTroiano\DigitalOcean\Requests\Insights\NotificationChannelBinding;
use WTroiano\DigitalOcean\Requests\Insights\NotificationChannelRequest;
use WTroiano\DigitalOcean\Requests\Insights\PostPromSeriesRequest;
use WTroiano\DigitalOcean\Requests\Insights\SlackNotificationConfig;
use WTroiano\DigitalOcean\Support\Pagination;

uses(TestCase::class);

it('resolves the configured singleton through the facade and publishes its configuration', function (): void {
    expect(DigitalOcean::getFacadeRoot())->toBe($this->app->make(Client::class))->toBeInstanceOf(Client::class);
    $paths = DigitalOceanServiceProvider::pathsToPublish(DigitalOceanServiceProvider::class, 'digitalocean-config');
    expect($paths)->toContain($this->app->configPath('digitalocean.php'));
});

beforeEach(function (): void {
    $this->app->register(DigitalOceanServiceProvider::class);
    $this->app['config']->set('digitalocean.token', 'token');
    Http::preventStrayRequests();
});

it('lists filtered droplets through Laravel and preserves the response metadata', function (): void {
    Http::fake(['*' => Http::response(['droplets' => [['id' => 7]]], 200, ['RateLimit-Remaining' => '50'])]);
    $result = DigitalOcean::droplets()->list(perPage: 10, page: 2, tagName: 'a b');
    expect($result->json()['droplets'][0]['id'])->toBe(7)
        ->and($result->http->header('RateLimit-Remaining'))->toBe('50');
    Http::assertSent(fn (Request $r): bool => $r->hasHeader('Authorization', 'Bearer token')
        && $r->url() === 'https://api.digitalocean.com/v2/droplets?per_page=10&page=2&tag_name=a%20b');
});

it('preserves explicit false and null in a typed JSON request', function (): void {
    Http::fake();
    DigitalOcean::droplets()->create(new DropletSingleCreate(
        name: 'example', size: 's-1vcpu-1gb', image: 'ubuntu-24-04-x64', sshKeys: [42], backups: false, tags: null,
    ));
    Http::assertSent(fn (Request $r): bool => $r->method() === 'POST' && $r->hasHeader('Content-Type', 'application/json')
        && $r->data() === ['name' => 'example', 'size' => 's-1vcpu-1gb', 'image' => 'ubuntu-24-04-x64', 'ssh_keys' => [42], 'backups' => false, 'tags' => null]);
});

it('sends repeated form values', function (): void {
    Http::fake();
    DigitalOcean::insights()->postPromSeries('nyc3', new PostPromSeriesRequest(['up', 'a+b']));
    Http::assertSent(fn (Request $r): bool => $r->hasHeader('Content-Type', 'application/x-www-form-urlencoded')
        && $r->body() === 'match%5B%5D=up&match%5B%5D=a%2Bb');
});

it('lets Laravel stream a custom payload and encode additional query parameters', function (): void {
    Http::fake(['*' => Http::response('', 204)]);
    $options = new RequestOptions(headers: ['X-Trace' => 'test'], query: ['flag' => false, 'ids' => [1, 2]], rawBody: '{}', stream: true);
    expect(DigitalOcean::domains()->get('foo/bar', $options)->json())->toBeNull();
    Http::assertSent(fn (Request $r): bool => $r->hasHeader('X-Trace', 'test') && $r->body() === '{}'
        && $r->url() === 'https://api.digitalocean.com/v2/domains/foo%2Fbar?flag=false&ids=1&ids=2');
});

it('serializes confirmation headers explicitly', function (): void {
    Http::fake();
    DigitalOcean::droplets()->destroyWithAssociatedResourcesDangerous(42, true);
    Http::assertSent(fn (Request $r): bool => $r->hasHeader('X-Dangerous', 'true'));
});

it('reports the DigitalOcean error and retry information', function (): void {
    Http::fake(['*' => Http::response(['id' => 'too_many_requests', 'message' => 'Try later', 'request_id' => 'abc'], 429, ['Retry-After' => '60'])]);
    expect(fn (): Response => DigitalOcean::account()->get())->toThrow(function (ApiException $e): void {
        expect($e->getCode())->toBe(429)->and($e->requestId)->toBe('abc')
            ->and($e->errorCode)->toBe('too_many_requests')->and($e->apiMessage)->toBe('Try later')
            ->and($e->response->header('Retry-After'))->toBe('60');
    });
    Http::assertSentCount(1);
});

it('rejects invalid targets before sending', function (): void {
    expect(fn (): Client => new Client(' ', resolve(Factory::class)))->toThrow(InvalidArgumentException::class)
        ->and(fn (): Response => DigitalOcean::domains()->get('..'))->toThrow(InvalidArgumentException::class)
        ->and(fn (): Response => DigitalOcean::inference()->uploadBatchFile('http://example.com', 'data'))->toThrow(InvalidArgumentException::class)
        ->and(fn (): Response => DigitalOcean::agentInference()->createChatCompletion(true, 'example.com', new ChatCompletionRequest([], 'model')))->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
});

it('lazily requests numbered pages without following arbitrary response URLs', function (): void {
    Http::fakeSequence()
        ->push(['droplets' => [['id' => 1], ['id' => 2]], 'links' => ['pages' => ['next' => 'https://example.com/?page=2']]])
        ->push(['droplets' => [['id' => 3]]]);
    $items = Pagination::items('droplets', fn (int $page): Response => DigitalOcean::droplets()->list(page: $page));
    Http::assertNothingSent();
    expect($items->pluck('id')->all())->toBe([1, 2, 3]);
    Http::assertSentCount(2);
    Http::assertSent(fn (Request $r): bool => $r->url() === 'https://api.digitalocean.com/v2/droplets?page=2');
});

it('rejects malformed collections', function (): void {
    Http::fake(['*' => Http::response(['droplets' => 'bad'])]);
    Pagination::items('droplets', fn (int $page): Response => DigitalOcean::droplets()->list(page: $page))->all();
})->throws(UnexpectedValueException::class);

it('rejects invalid droplet filters before HTTP', function (array $filters): void {
    Http::fake();
    expect(fn (): Response => DigitalOcean::droplets()->list(...$filters))->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
})->with([
    'below first page' => [['page' => 0]],
    'above page size' => [['perPage' => 201]],
    'unknown type' => [['type' => 'unknown']],
    'tag and name' => [['tagName' => 'dev', 'name' => 'web']],
    'tag and type' => [['tagName' => 'dev', 'type' => 'gpus']],
    'overridden page size' => [['options' => new RequestOptions(query: ['per_page' => 500])]],
]);

it('rejects invalid nested thresholds before HTTP', function (): void {
    Http::fake();
    $body = new AlertRuleCreateRequest(new AlertRuleCreateRequestSpec(
        'CPU', new MetricsQuery('cpu'), new AlertThresholds('THRESHOLD_OPERATOR_GREATER_THAN'), [new NotificationChannelBinding('channel')]
    ));
    expect(fn (): Response => DigitalOcean::insights()->createAlertRule($body))->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
});

it('accepts inclusive page boundaries and a combined name and type', function (): void {
    Http::fake();
    DigitalOcean::droplets()->list(perPage: 200, page: 1, name: 'gpu', type: 'gpus');
    Http::assertSent(fn (Request $r): bool => $r->url() === 'https://api.digitalocean.com/v2/droplets?per_page=200&page=1&name=gpu&type=gpus');
});

it('requires exactly one notification destination', function (): void {
    Http::fake();
    $email = new EmailNotificationConfig('ops@example.com');
    $slack = new SlackNotificationConfig('ops');
    foreach ([new NotificationChannelRequest('ops'), new NotificationChannelRequest('ops', $email, $slack)] as $invalid) {
        expect(fn (): Response => DigitalOcean::insights()->createNotificationChannel($invalid))->toThrow(InvalidArgumentException::class);
    }

    Http::assertNothingSent();
    DigitalOcean::insights()->createNotificationChannel(new NotificationChannelRequest('ops', $email));
    Http::assertSent(fn (Request $r): bool => $r->data() === ['name' => 'ops', 'email' => ['to' => 'ops@example.com']]);
});

it('allows both thresholds and rejects invalid list members', function (): void {
    Http::fake();
    $spec = new AlertRuleCreateRequestSpec('CPU', new MetricsQuery('cpu'), new AlertThresholds('THRESHOLD_OPERATOR_GREATER_THAN', warning: 80, critical: 95), [new NotificationChannelBinding('channel')]);
    DigitalOcean::insights()->createAlertRule(new AlertRuleCreateRequest($spec));
    Http::assertSent(fn (Request $r): bool => $r->data()['spec']['thresholds'] === ['operator' => 'THRESHOLD_OPERATOR_GREATER_THAN', 'warning' => 80, 'critical' => 95]);
    expect(fn (): Response => DigitalOcean::droplets()->create(new DropletSingleCreate('web', 's-1vcpu-1gb', 123, tags: [false])))->toThrow(InvalidArgumentException::class);
    Http::assertSentCount(1);
});

it('round trips the published Droplet creation examples through Laravel', function (): void {
    $examples = json_decode(file_get_contents(__DIR__.'/Fixtures/droplets.json'), true, flags: JSON_THROW_ON_ERROR);
    $payload = $examples['droplet_create_request']['value'];
    $response = $examples['droplet_create_response']['value'];
    Http::fake(['api.digitalocean.com/v2/droplets' => Http::response($response, 202)]);
    $result = DigitalOcean::droplets()->create(new DropletSingleCreate(
        name: $payload['name'], size: $payload['size'], image: $payload['image'], region: $payload['region'], sshKeys: $payload['ssh_keys'],
        backups: true, ipv6: true, monitoring: true, tags: $payload['tags'], userData: $payload['user_data'], vpcUuid: $payload['vpc_uuid'], subnetUuid: $payload['subnet_uuid'],
    ));
    expect($result->json())->toBe($response)->and($result->http->status())->toBe(202);
    expect(Http::recorded()->first()[0]->data())->toEqual($payload);
});

it('preserves earlier consumer imports through the Laravel facade', function (): void {
    Http::fakeSequence()->push(['account' => ['uuid' => 'example']])->push(['id' => 'forbidden'], 403);
    $options = new WTroiano\DigitalOcean\RequestOptions(headers: ['X-Trace' => 'legacy']);
    $result = DigitalOcean::account()->get(options: $options);
    expect($result)->toBeInstanceOf(WTroiano\DigitalOcean\Response::class)
        ->and($result->json()['account']['uuid'])->toBe('example')
        ->and(Omitted::Value)->toBe(WTroiano\DigitalOcean\Enums\Omitted::Value)
        ->and(new DropletSingleCreate('web', 's-1vcpu-1gb', 42))->toBeInstanceOf(Fields::class)
        ->and(is_a(WTroiano\DigitalOcean\DigitalOceanServiceProvider::class, DigitalOceanServiceProvider::class, true))->toBeTrue()
        ->and(is_a(WTroiano\DigitalOcean\Pagination::class, Pagination::class, true))->toBeTrue()
        ->and(fn (): Response => DigitalOcean::account()->get())->toThrow(WTroiano\DigitalOcean\ApiException::class);
    Http::assertSent(fn (Request $r): bool => $r->hasHeader('X-Trace', 'legacy'));
});

it('keeps the original aliases when another loader boots the package', function (): void {
    $options = new WTroiano\DigitalOcean\RequestOptions(stream: true);

    require __DIR__.'/../src/Support/aliases.php';

    expect($options)->toBeInstanceOf(RequestOptions::class)
        ->and($options->stream)->toBeTrue()
        ->and(new WTroiano\DigitalOcean\RequestOptions)->toBeInstanceOf(RequestOptions::class);
});
