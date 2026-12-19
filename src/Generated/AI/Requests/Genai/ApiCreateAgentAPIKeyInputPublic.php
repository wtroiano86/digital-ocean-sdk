<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateAgentAPIKeyInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $agentUuid = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_uuid' => $this->agentUuid,
            'name' => $this->name,
        ];
    }
}
