<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcnatgateways;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcNatGatewayUpdate extends Fields
{
    /**
     * @param  list<VpcNatGatewayUpdateVpcsItem>|Omitted  $vpcs
     */
    public function __construct(
        public string $name,
        public int $size,
        public array|Omitted $vpcs = Omitted::Value,
        public int|Omitted $udpTimeoutSeconds = Omitted::Value,
        public int|Omitted $icmpTimeoutSeconds = Omitted::Value,
        public int|Omitted $tcpTimeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'size' => $this->size,
            'vpcs' => $this->vpcs,
            'udp_timeout_seconds' => $this->udpTimeoutSeconds,
            'icmp_timeout_seconds' => $this->icmpTimeoutSeconds,
            'tcp_timeout_seconds' => $this->tcpTimeoutSeconds,
        ];
    }
}
