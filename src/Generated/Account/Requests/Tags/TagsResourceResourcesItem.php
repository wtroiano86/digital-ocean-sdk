<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Tags;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TagsResourceResourcesItem extends Fields
{
    /**
     * @param  'droplet'|'image'|'volume'|'volume_snapshot'|Omitted  $resourceType
     */
    public function __construct(
        public string|Omitted $resourceId = Omitted::Value,
        public string|Omitted $resourceType = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'resource_id' => $this->resourceId,
            'resource_type' => $this->resourceType,
        ];
    }
}
