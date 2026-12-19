<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Uptime;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateCheckRequest extends Fields
{
    /**
     * @param  'ping'|'http'|'https'|Omitted  $type
     * @param  list<'us_east'|'us_west'|'eu_west'|'se_asia'>|Omitted  $regions
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $type = Omitted::Value,
        public string|Omitted $target = Omitted::Value,
        public array|Omitted $regions = Omitted::Value,
        public bool|Omitted $enabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'target' => $this->target,
            'regions' => $this->regions,
            'enabled' => $this->enabled,
        ];
    }
}
