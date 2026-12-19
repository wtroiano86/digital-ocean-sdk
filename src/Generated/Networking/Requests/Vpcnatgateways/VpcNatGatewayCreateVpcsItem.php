<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcnatgateways;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcNatGatewayCreateVpcsItem extends Fields
{
    public function __construct(
        public string $vpcUuid,
        public string|Omitted $subnetUuid = Omitted::Value,
        public bool|Omitted $defaultGateway = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'vpc_uuid' => $this->vpcUuid,
            'subnet_uuid' => $this->subnetUuid,
            'default_gateway' => $this->defaultGateway,
        ];
    }
}
