<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateSpeechRequest extends Fields
{
    public function __construct(
        public string $model,
        public string $input,
        public string|Omitted $voice = Omitted::Value,
        public string|Omitted $responseFormat = Omitted::Value,
        public string|Omitted $instructions = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model' => $this->model,
            'input' => $this->input,
            'voice' => $this->voice,
            'response_format' => $this->responseFormat,
            'instructions' => $this->instructions,
        ];
    }
}
