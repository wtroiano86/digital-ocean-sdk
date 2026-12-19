<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateResponseRequest extends Fields
{
    /**
     * @param  string|list<CreateResponseRequestInput1Item>  $input
     * @param  list<CreateResponseRequestToolsItem>|null|Omitted  $tools
     * @param  'none'|'auto'|'required'|CreateResponseRequestToolChoice1|Omitted  $toolChoice
     * @param  string|list<string>|null|Omitted  $stop
     */
    public function __construct(
        public string $model,
        public string|array $input,
        public int|null|Omitted $maxOutputTokens = Omitted::Value,
        public float|null|Omitted $temperature = Omitted::Value,
        public bool|null|Omitted $stream = Omitted::Value,
        public string|null|Omitted $instructions = Omitted::Value,
        public float|null|Omitted $topP = Omitted::Value,
        public CreateResponseRequestStreamOptions|null|Omitted $streamOptions = Omitted::Value,
        public array|null|Omitted $tools = Omitted::Value,
        public string|CreateResponseRequestToolChoice1|Omitted $toolChoice = Omitted::Value,
        public string|array|null|Omitted $stop = Omitted::Value,
        public stdClass|null|Omitted $metadata = Omitted::Value,
        public string|null|Omitted $user = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model' => $this->model,
            'input' => $this->input,
            'max_output_tokens' => $this->maxOutputTokens,
            'temperature' => $this->temperature,
            'stream' => $this->stream,
            'instructions' => $this->instructions,
            'top_p' => $this->topP,
            'stream_options' => $this->streamOptions,
            'tools' => $this->tools,
            'tool_choice' => $this->toolChoice,
            'stop' => $this->stop,
            'metadata' => $this->metadata,
            'user' => $this->user,
        ];
    }
}
