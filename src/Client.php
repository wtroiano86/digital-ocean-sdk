<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean;

use Illuminate\Http\Client\Factory;
use SensitiveParameter;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Resources\ResourceAccessors;

final readonly class Client
{
    use ResourceAccessors;

    private Transport $transport;

    public function __construct(#[SensitiveParameter] string $token, Factory $http, int $timeout = 30)
    {
        $this->transport = new Transport($token, $http, $timeout);
    }
}
