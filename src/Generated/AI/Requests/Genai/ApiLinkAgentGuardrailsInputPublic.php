<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiLinkAgentGuardrailsInputPublic extends Fields
{
    /**
     * @param  list<ApiAgentGuardrailInput>|Omitted  $guardrails
     */
    public function __construct(
        public string|Omitted $agentUuid = Omitted::Value,
        public array|Omitted $guardrails = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_uuid' => $this->agentUuid,
            'guardrails' => $this->guardrails,
        ];
    }
}
