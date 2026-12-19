<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionUpdate extends Fields
{
    /**
     * @param  string|list<string>|ConnectionUpdateUpdateMask2|Omitted  $updateMask
     */
    public function __construct(
        public string|array|ConnectionUpdateUpdateMask2|Omitted $updateMask = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public bool|Omitted $isDefault = Omitted::Value,
        public stdClass|Omitted $connectionParameters = Omitted::Value,
        public ConnectionNetwork|null|Omitted $network = Omitted::Value,
        public bool|Omitted $deletionProtected = Omitted::Value,
        public string|Omitted $apiKey = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'update_mask' => $this->updateMask,
            'name' => $this->name,
            'is_default' => $this->isDefault,
            'connection_parameters' => $this->connectionParameters,
            'network' => $this->network,
            'deletion_protected' => $this->deletionProtected,
            'api_key' => $this->apiKey,
        ];
    }
}
