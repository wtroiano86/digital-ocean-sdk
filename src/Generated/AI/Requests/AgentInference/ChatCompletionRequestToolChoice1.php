<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ChatCompletionRequestToolChoice1 extends Fields
{
    /**
     * @param  'function'  $type
     */
    public function __construct(
        public string $type,
        public ChatCompletionRequestToolChoice1Function $function,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'function' => $this->function,
        ];
    }
}
