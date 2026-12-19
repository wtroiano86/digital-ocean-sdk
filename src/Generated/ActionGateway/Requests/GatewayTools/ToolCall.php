<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayTools;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ToolCall extends Fields
{
    public function __construct(
        public string $tool,
        public CacheControls|Omitted $cache = Omitted::Value,
        public string|Omitted $version = Omitted::Value,
        public stdClass|Omitted $arguments = Omitted::Value,
        public string|Omitted $connectionId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tool' => $this->tool,
            'cache' => $this->cache,
            'version' => $this->version,
            'arguments' => $this->arguments,
            'connection_id' => $this->connectionId,
        ];
    }
}
