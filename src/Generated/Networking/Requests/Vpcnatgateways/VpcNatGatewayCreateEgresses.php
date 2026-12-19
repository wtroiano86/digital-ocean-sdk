<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcnatgateways;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcNatGatewayCreateEgresses extends Fields
{
    /**
     * @param  list<VpcNatGatewayCreateEgressesPublicGatewaysItem>|Omitted  $publicGateways
     */
    public function __construct(
        public array|Omitted $publicGateways = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'public_gateways' => $this->publicGateways,
        ];
    }
}
