<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Http;
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Facades\DigitalOcean;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Requests\Droplets\DropletSingleCreate;

require __DIR__.'/vendor/autoload.php';

$app = Application::configure(basePath: __DIR__)->create();
$app->make(Kernel::class)->bootstrap();
config(['digitalocean.token' => 'consumer-fixture']);
Http::preventStrayRequests();
Http::fake([
    'api.digitalocean.com/v2/account' => Http::response(['account' => ['uuid' => 'example']]),
    'api.digitalocean.com/v2/droplets' => Http::response(['droplet' => ['id' => 42]], 202),
]);
throw_if(DigitalOcean::getFacadeRoot() !== $app->make(Client::class)
    || DigitalOcean::account()->get()->json()['account']['uuid'] !== 'example'
    || ! Http::recorded()->first()[0]->hasHeader('Authorization', 'Bearer consumer-fixture'), RuntimeException::class, 'Laravel package discovery or HTTP integration failed.');

$result = DigitalOcean::droplets()->create(
    new DropletSingleCreate('web', 's-1vcpu-1gb', 'ubuntu-24-04-x64', sshKeys: [123], backups: false),
    options: new RequestOptions(headers: ['X-Trace' => 'installed']),
);
$request = Http::recorded()->last()[0];
throw_if($result->json()['droplet']['id'] !== 42 || ! $request->hasHeader('X-Trace', 'installed')
    || $request->data() !== ['name' => 'web', 'size' => 's-1vcpu-1gb', 'image' => 'ubuntu-24-04-x64', 'ssh_keys' => [123], 'backups' => false], RuntimeException::class, 'Installed request or options mapping failed.');

echo "Verified Laravel discovery, facade, typed request and options.\n";
