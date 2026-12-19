<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Autoscalepools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AutoscalePoolDropletTemplate extends Fields
{
    /**
     * @param  'nyc1'|'nyc2'|'nyc3'|'ams2'|'ams3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'lon1'|'fra1'|'tor1'|'blr1'|'syd1'  $region
     * @param  list<string>  $sshKeys
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string $region,
        public string $size,
        public string $image,
        public array $sshKeys,
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
        public bool|Omitted $withDropletAgent = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public bool|Omitted $ipv6 = Omitted::Value,
        public string|Omitted $userData = Omitted::Value,
        public bool|Omitted $publicNetworking = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'region' => $this->region,
            'size' => $this->size,
            'image' => $this->image,
            'ssh_keys' => $this->sshKeys,
            'name' => $this->name,
            'tags' => $this->tags,
            'vpc_uuid' => $this->vpcUuid,
            'with_droplet_agent' => $this->withDropletAgent,
            'project_id' => $this->projectId,
            'ipv6' => $this->ipv6,
            'user_data' => $this->userData,
            'public_networking' => $this->publicNetworking,
        ];
    }
}
