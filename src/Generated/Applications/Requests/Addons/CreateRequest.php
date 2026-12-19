<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Addons;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateRequest extends Fields
{
    /**
     * @param  list<AddonsResourceMetadata>  $metadata
     */
    public function __construct(
        public string $appSlug,
        public string $planSlug,
        public string $name,
        public array $metadata,
        public int|Omitted $linkedDropletId = Omitted::Value,
        public string|Omitted $fleetUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'app_slug' => $this->appSlug,
            'plan_slug' => $this->planSlug,
            'name' => $this->name,
            'metadata' => $this->metadata,
            'linked_droplet_id' => $this->linkedDropletId,
            'fleet_uuid' => $this->fleetUuid,
        ];
    }
}
