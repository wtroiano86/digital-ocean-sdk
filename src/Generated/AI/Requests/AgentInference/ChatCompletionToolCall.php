<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ChatCompletionToolCall extends Fields
{
    /**
     * @param  'function'  $type
     */
    public function __construct(
        public string $id,
        public string $type,
        public ChatCompletionToolCallFunction $function,
    ) {}

    public function fields(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'function' => $this->function,
        ];
    }
}
