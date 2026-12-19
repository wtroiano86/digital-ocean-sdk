<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VolumeActions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VolumeActionPostAttach extends Fields
{
    /**
     * @param  'attach'|'detach'|'resize'  $type
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'|Omitted  $region
     * @param  list<string>|null|Omitted  $tags
     */
    public function __construct(
        public string $type,
        public int $dropletId,
        public string|Omitted $region = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'droplet_id' => $this->dropletId,
            'region' => $this->region,
            'tags' => $this->tags,
        ];
    }
}
