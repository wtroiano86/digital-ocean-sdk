<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerResync extends Fields
{
    public function __construct(
        public string|Omitted $userId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'user_id' => $this->userId,
        ];
    }
}
