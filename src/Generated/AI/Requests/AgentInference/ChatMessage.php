<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ChatMessage extends Fields
{
    /**
     * @param  'system'|'developer'|'user'|'assistant'|'tool'  $role
     * @param  list<ChatCompletionToolCall>|Omitted  $toolCalls
     */
    public function __construct(
        public string $role,
        public string|null|Omitted $content = Omitted::Value,
        public string|null|Omitted $refusal = Omitted::Value,
        public array|Omitted $toolCalls = Omitted::Value,
        public string|Omitted $toolCallId = Omitted::Value,
        public string|null|Omitted $reasoningContent = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'role' => $this->role,
            'content' => $this->content,
            'refusal' => $this->refusal,
            'tool_calls' => $this->toolCalls,
            'tool_call_id' => $this->toolCallId,
            'reasoning_content' => $this->reasoningContent,
        ];
    }
}
