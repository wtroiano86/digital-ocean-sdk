<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Illuminate\Http\Client\Factory;
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Support\Pagination;

require __DIR__.'/vendor/autoload.php';

throw_if(InstalledVersions::isInstalled('laravel/framework'), RuntimeException::class, 'The SDK pulled in the full Laravel framework.');

$http = new Factory;
$http->preventStrayRequests();
$http->fake([
    'api.digitalocean.com/v2/droplets?page=1' => Factory::response(['droplets' => [['id' => 42]]]),
]);
$client = new Client('consumer-fixture', $http);
$ids = Pagination::items('droplets', fn (int $page): Response => $client->droplets()->list(page: $page))->pluck('id')->all();
throw_if($ids !== [42], RuntimeException::class, 'The component-only client failed to read Droplets.');

echo "Verified the SDK with standalone Illuminate components.\n";
