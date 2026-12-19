<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerToolsUpdate extends Fields
{
    /**
     * @param  list<string>  $enabledToolSlugs
     */
    public function __construct(
        public array $enabledToolSlugs,
        public string|Omitted $userId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabledToolSlugs' => $this->enabledToolSlugs,
            'user_id' => $this->userId,
        ];
    }
}
