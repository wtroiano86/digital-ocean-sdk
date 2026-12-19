<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreateNetworkVpc extends Fields
{
    /**
     * @param  list<ConnectionCreateNetworkVpcDestinationsItem>|Omitted  $destinations
     */
    public function __construct(
        public string|Omitted $vpcUuid = Omitted::Value,
        public array|Omitted $destinations = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'vpc_uuid' => $this->vpcUuid,
            'destinations' => $this->destinations,
        ];
    }
}
