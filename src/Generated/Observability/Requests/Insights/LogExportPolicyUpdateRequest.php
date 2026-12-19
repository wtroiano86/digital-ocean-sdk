<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogExportPolicyUpdateRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $resourceUrns
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $destinationUuid = Omitted::Value,
        public bool|Omitted $enabled = Omitted::Value,
        public array|Omitted $resourceUrns = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'destination_uuid' => $this->destinationUuid,
            'enabled' => $this->enabled,
            'resource_urns' => $this->resourceUrns,
        ];
    }
}
