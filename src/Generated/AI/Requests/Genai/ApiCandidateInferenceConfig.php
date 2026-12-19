<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCandidateInferenceConfig extends Fields
{
    public function __construct(
        public string|Omitted $reasoningEffort = Omitted::Value,
        public string|Omitted $stopToken = Omitted::Value,
        public string|Omitted $systemPrompt = Omitted::Value,
        public float|Omitted $temperature = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'reasoning_effort' => $this->reasoningEffort,
            'stop_token' => $this->stopToken,
            'system_prompt' => $this->systemPrompt,
            'temperature' => $this->temperature,
        ];
    }
}
