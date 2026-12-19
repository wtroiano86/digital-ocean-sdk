<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcnatgateways;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcNatGatewayCreate extends Fields
{
    /**
     * @param  'PUBLIC'  $type
     * @param  'nyc1'|'nyc2'|'nyc3'|'ams2'|'ams3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'lon1'|'fra1'|'tor1'|'blr1'|'syd1'|'atl1'  $region
     * @param  list<VpcNatGatewayCreateVpcsItem>  $vpcs
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $region,
        public int $size,
        public array $vpcs,
        public int|Omitted $udpTimeoutSeconds = Omitted::Value,
        public int|Omitted $icmpTimeoutSeconds = Omitted::Value,
        public int|Omitted $tcpTimeoutSeconds = Omitted::Value,
        public VpcNatGatewayCreateEgresses|Omitted $egresses = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'region' => $this->region,
            'size' => $this->size,
            'vpcs' => $this->vpcs,
            'udp_timeout_seconds' => $this->udpTimeoutSeconds,
            'icmp_timeout_seconds' => $this->icmpTimeoutSeconds,
            'tcp_timeout_seconds' => $this->tcpTimeoutSeconds,
            'egresses' => $this->egresses,
        ];
    }
}
