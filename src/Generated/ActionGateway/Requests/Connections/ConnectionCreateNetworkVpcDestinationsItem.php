<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreateNetworkVpcDestinationsItem extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedIpCidrs
     */
    public function __construct(
        public string|Omitted $host = Omitted::Value,
        public int|Omitted $port = Omitted::Value,
        public array|Omitted $allowedIpCidrs = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'allowed_ip_cidrs' => $this->allowedIpCidrs,
        ];
    }
}
