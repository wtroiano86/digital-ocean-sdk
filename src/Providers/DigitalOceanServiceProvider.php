<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Providers;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\ServiceProvider;
use WTroiano\DigitalOcean\Client;

final class DigitalOceanServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/digitalocean.php', 'digitalocean');
        $this->app->singleton(static function (Application $app): Client {
            $config = $app->make(Repository::class);

            return new Client($config->string('digitalocean.token'), $app->make(Factory::class), $config->integer('digitalocean.timeout'));
        });
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../../config/digitalocean.php' => $this->app->configPath('digitalocean.php')], 'digitalocean-config');
    }
}
