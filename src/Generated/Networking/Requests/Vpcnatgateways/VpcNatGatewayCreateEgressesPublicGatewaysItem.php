<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcnatgateways;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcNatGatewayCreateEgressesPublicGatewaysItem extends Fields
{
    public function __construct(
        public string|Omitted $ip = Omitted::Value,
        public string|Omitted $ipv4 = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'ip' => $this->ip,
            'ipv4' => $this->ipv4,
        ];
    }
}
