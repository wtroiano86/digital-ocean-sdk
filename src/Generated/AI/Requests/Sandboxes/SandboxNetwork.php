<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxNetwork extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowHosts
     * @param  list<string>|Omitted  $allowIps
     */
    public function __construct(
        public array|Omitted $allowHosts = Omitted::Value,
        public array|Omitted $allowIps = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
        public string|Omitted $subnetUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'allow_hosts' => $this->allowHosts,
            'allow_ips' => $this->allowIps,
            'vpc_uuid' => $this->vpcUuid,
            'subnet_uuid' => $this->subnetUuid,
        ];
    }
}
