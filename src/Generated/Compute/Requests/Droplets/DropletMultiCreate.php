<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Droplets;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DropletMultiCreate extends Fields
{
    /**
     * @param  list<string>  $names
     * @param  list<string|int>|Omitted  $sshKeys
     * @param  list<string>|null|Omitted  $tags
     * @param  list<string>|Omitted  $volumes
     */
    public function __construct(
        public array $names,
        public string $size,
        public string|int $image,
        public string|Omitted $region = Omitted::Value,
        public array|Omitted $sshKeys = Omitted::Value,
        public bool|Omitted $backups = Omitted::Value,
        public DropletBackupPolicy|Omitted $backupPolicy = Omitted::Value,
        public bool|Omitted $ipv6 = Omitted::Value,
        public bool|Omitted $monitoring = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
        public string|Omitted $userData = Omitted::Value,
        public bool|Omitted $privateNetworking = Omitted::Value,
        public array|Omitted $volumes = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
        public string|Omitted $subnetUuid = Omitted::Value,
        public bool|Omitted $withDropletAgent = Omitted::Value,
        public bool|Omitted $publicNetworking = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'names' => $this->names,
            'size' => $this->size,
            'image' => $this->image,
            'region' => $this->region,
            'ssh_keys' => $this->sshKeys,
            'backups' => $this->backups,
            'backup_policy' => $this->backupPolicy,
            'ipv6' => $this->ipv6,
            'monitoring' => $this->monitoring,
            'tags' => $this->tags,
            'user_data' => $this->userData,
            'private_networking' => $this->privateNetworking,
            'volumes' => $this->volumes,
            'vpc_uuid' => $this->vpcUuid,
            'subnet_uuid' => $this->subnetUuid,
            'with_droplet_agent' => $this->withDropletAgent,
            'public_networking' => $this->publicNetworking,
        ];
    }
}
