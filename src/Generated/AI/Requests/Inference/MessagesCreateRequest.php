<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MessagesCreateRequest extends Fields
{
    /**
     * @param  list<MessagesApiMessageParam>  $messages
     * @param  string|list<MessagesRequestTextBlockParam>|Omitted  $system
     * @param  list<string>|Omitted  $stopSequences
     * @param  list<MessagesToolDefinitionParam>|Omitted  $tools
     * @param  'none'|'minimal'|'low'|'medium'|'high'|'xhigh'|null|Omitted  $reasoningEffort
     * @param  'standard'|'fast'|null|Omitted  $speed
     */
    public function __construct(
        public string $model,
        public int $maxTokens,
        public array $messages,
        public string|array|Omitted $system = Omitted::Value,
        public array|Omitted $stopSequences = Omitted::Value,
        public bool|Omitted $stream = Omitted::Value,
        public float|null|Omitted $temperature = Omitted::Value,
        public float|null|Omitted $topP = Omitted::Value,
        public int|null|Omitted $topK = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
        public string|MessagesToolChoiceParam1|Omitted $toolChoice = Omitted::Value,
        public MessagesCreateRequestMetadata|Omitted $metadata = Omitted::Value,
        public string|null|Omitted $reasoningEffort = Omitted::Value,
        public string|null|Omitted $speed = Omitted::Value,
        public MessagesThinkingConfigParam|null|Omitted $thinking = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model' => $this->model,
            'max_tokens' => $this->maxTokens,
            'messages' => $this->messages,
            'system' => $this->system,
            'stop_sequences' => $this->stopSequences,
            'stream' => $this->stream,
            'temperature' => $this->temperature,
            'top_p' => $this->topP,
            'top_k' => $this->topK,
            'tools' => $this->tools,
            'tool_choice' => $this->toolChoice,
            'metadata' => $this->metadata,
            'reasoning_effort' => $this->reasoningEffort,
            'speed' => $this->speed,
            'thinking' => $this->thinking,
        ];
    }
}
