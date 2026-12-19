<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use WTroiano\DigitalOcean\Providers\DigitalOceanServiceProvider;

uses(TestCase::class);

beforeEach(function (): void {
    $this->app->register(DigitalOceanServiceProvider::class);
    config(['digitalocean.token' => 'fixture-token']);
    Http::preventStrayRequests();
});

it('reads two DNS pages and keeps the filter', function (): void {
    $base = 'https://api.digitalocean.com/v2/domains/example.com/records?type=A&per_page=100&page=';
    Http::fake([
        $base.'1' => Http::response(['domain_records' => [['data' => '192.0.2.1']], 'links' => ['pages' => ['next' => $base.'2']]]),
        $base.'2' => Http::response(['domain_records' => [['data' => '192.0.2.2']]]),
    ]);
    require __DIR__.'/laravel-2.php';
    expect($addresses)->toBe(['192.0.2.1', '192.0.2.2']);
    Http::assertSentCount(2);
});

it('keeps the default client unchanged after a tenant call', function (): void {
    $tenantToken = 'tenant-fixture';
    Http::fake(['api.digitalocean.com/v2/account' => fn (Request $request) => Http::response([
        'account' => ['uuid' => $request->hasHeader('Authorization', 'Bearer tenant-fixture') ? 'tenant' : 'default'],
    ])]);
    require __DIR__.'/laravel-3.php';
    require __DIR__.'/laravel-1.php';
    expect($tenantUuid)->toBe('tenant')->and($uuid)->toBe('default');
});

it('maps the DNS payload and response', function (): void {
    Http::fake(['api.digitalocean.com/v2/domains/example.com/records' => Http::response(['domain_record' => ['id' => 7]], 201)]);
    require __DIR__.'/laravel-4.php';
    expect($recordId)->toBe(7);
    Http::assertSent(fn (Request $r): bool => $r->method() === 'POST' && $r->data() === [
        'type' => 'A', 'name' => 'web', 'data' => '192.0.2.10', 'ttl' => 300,
    ]);
});

it('looks up the action without repeating a write', function (string $file): void {
    $actionId = 123;
    Http::fake(['api.digitalocean.com/v2/actions/123' => Http::response(['action' => ['id' => 123, 'status' => 'completed']])]);
    require __DIR__.'/'.$file;
    expect($status)->toBe('completed');
    Http::assertSentCount(1);
})->with(['laravel-5.php', 'actions-1.php']);

it('uses the skill pagination example', function (): void {
    Http::fake(['api.digitalocean.com/v2/droplets?per_page=25&page=1&tag_name=web' => Http::response(['droplets' => [['id' => 42]]])]);
    require __DIR__.'/digitalocean-api-1.php';
    expect($ids)->toBe([42]);
});

it('runs the Boost test example', function (): void {
    require __DIR__.'/digitalocean-testing-1.php';
});

it('runs the quick start and lazy collection example', function (): void {
    Http::fake([
        'api.digitalocean.com/v2/droplets?per_page=20&page=1&tag_name=web' => Http::response(['droplets' => [['id' => 9]]], 200, ['RateLimit-Remaining' => '19']),
        'api.digitalocean.com/v2/droplets?per_page=100&page=1' => Http::response(['droplets' => [['name' => 'web-01']]]),
    ]);
    require __DIR__.'/README-1.php';
    expect($droplets)->toBe([['id' => 9]])->and($remaining)->toBe('19')->and($names)->toBe(['web-01']);
});

it('checks the quick start create example offline', function (): void {
    Http::fake(['api.digitalocean.com/v2/droplets' => Http::response(['droplet' => ['id' => 42]], 202)]);
    require __DIR__.'/README-2.php';
    expect($id)->toBe(42);
    Http::assertSent(fn (Request $request): bool => $request->method() === 'POST' && $request->data()['tags'] === ['web']);
});

it('runs the README testing example', function (): void {
    require __DIR__.'/README-3.php';
    expect($account['uuid'])->toBe('example');
});
