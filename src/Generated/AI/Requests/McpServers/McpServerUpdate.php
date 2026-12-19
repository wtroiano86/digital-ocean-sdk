<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerUpdate extends Fields
{
    public function __construct(
        public string|Omitted $description = Omitted::Value,
        public int|Omitted $discoveriesPerMinute = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'description' => $this->description,
            'discoveries_per_minute' => $this->discoveriesPerMinute,
        ];
    }
}
