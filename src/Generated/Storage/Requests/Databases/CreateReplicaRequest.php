<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateReplicaRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public string $size,
        public string|Omitted $region = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public string|Omitted $privateNetworkUuid = Omitted::Value,
        public int|Omitted $storageSizeMib = Omitted::Value,
        public DoSettings|Omitted $doSettings = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'size' => $this->size,
            'region' => $this->region,
            'tags' => $this->tags,
            'private_network_uuid' => $this->privateNetworkUuid,
            'storage_size_mib' => $this->storageSizeMib,
            'do_settings' => $this->doSettings,
        ];
    }
}
