<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ChatCompletionToolCallFunction extends Fields
{
    public function __construct(
        public string $name,
        public string $arguments,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'arguments' => $this->arguments,
        ];
    }
}
