<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiAgentGuardrailInput extends Fields
{
    public function __construct(
        public string|Omitted $guardrailUuid = Omitted::Value,
        public int|Omitted $priority = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'guardrail_uuid' => $this->guardrailUuid,
            'priority' => $this->priority,
        ];
    }
}
