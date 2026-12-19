<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Uptime;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateCheckRequest extends Fields
{
    /**
     * @param  'ping'|'http'|'https'  $type
     * @param  list<'us_east'|'us_west'|'eu_west'|'se_asia'>  $regions
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $target,
        public array $regions,
        public bool $enabled,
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
