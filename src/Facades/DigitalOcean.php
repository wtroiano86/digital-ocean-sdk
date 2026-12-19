<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Facades;

use Illuminate\Support\Facades\Facade;
use WTroiano\DigitalOcean\Client;

/** @mixin Client */
final class DigitalOcean extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
