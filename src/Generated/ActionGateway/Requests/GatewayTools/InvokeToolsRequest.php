<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayTools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class InvokeToolsRequest extends Fields
{
    /**
     * @param  list<ToolCall>  $tools
     */
    public function __construct(
        public array $tools,
        public string|Omitted $rationale = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tools' => $this->tools,
            'rationale' => $this->rationale,
        ];
    }
}
