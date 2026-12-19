<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerNetwork extends Fields
{
    public function __construct(
        public McpServerNetworkVpc|Omitted $vpc = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'vpc' => $this->vpc,
        ];
    }
}
