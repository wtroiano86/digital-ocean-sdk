<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ChatCompletionRequest extends Fields
{
    /**
     * @param  list<ChatMessage>  $messages
     * @param  list<ChatCompletionTool>|Omitted  $tools
     * @param  'none'|'auto'|'required'|ChatCompletionRequestToolChoice1|Omitted  $toolChoice
     * @param  string|list<string>|Omitted  $stop
     * @param  'none'|'minimal'|'low'|'medium'|'high'|'xhigh'|null|Omitted  $reasoningEffort
     */
    public function __construct(
        public array $messages,
        public string $model,
        public int|null|Omitted $maxTokens = Omitted::Value,
        public int|null|Omitted $maxCompletionTokens = Omitted::Value,
        public float|null|Omitted $frequencyPenalty = Omitted::Value,
        public float|null|Omitted $presencePenalty = Omitted::Value,
        public int|null|Omitted $topLogprobs = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
        public string|ChatCompletionRequestToolChoice1|Omitted $toolChoice = Omitted::Value,
        public bool|null|Omitted $stream = Omitted::Value,
        public string|array|Omitted $stop = Omitted::Value,
        public stdClass|null|Omitted $logitBias = Omitted::Value,
        public bool|null|Omitted $logprobs = Omitted::Value,
        public int|null|Omitted $n = Omitted::Value,
        public ChatCompletionRequestStreamOptions|null|Omitted $streamOptions = Omitted::Value,
        public string|null|Omitted $reasoningEffort = Omitted::Value,
        public int|null|Omitted $seed = Omitted::Value,
        public stdClass|null|Omitted $metadata = Omitted::Value,
        public float|null|Omitted $temperature = Omitted::Value,
        public float|null|Omitted $topP = Omitted::Value,
        public string|Omitted $user = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'messages' => $this->messages,
            'model' => $this->model,
            'max_tokens' => $this->maxTokens,
            'max_completion_tokens' => $this->maxCompletionTokens,
            'frequency_penalty' => $this->frequencyPenalty,
            'presence_penalty' => $this->presencePenalty,
            'top_logprobs' => $this->topLogprobs,
            'tools' => $this->tools,
            'tool_choice' => $this->toolChoice,
            'stream' => $this->stream,
            'stop' => $this->stop,
            'logit_bias' => $this->logitBias,
            'logprobs' => $this->logprobs,
            'n' => $this->n,
            'stream_options' => $this->streamOptions,
            'reasoning_effort' => $this->reasoningEffort,
            'seed' => $this->seed,
            'metadata' => $this->metadata,
            'temperature' => $this->temperature,
            'top_p' => $this->topP,
            'user' => $this->user,
        ];
    }
}
