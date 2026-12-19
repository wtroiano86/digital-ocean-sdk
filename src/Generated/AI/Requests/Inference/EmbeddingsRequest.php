<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EmbeddingsRequest extends Fields
{
    /**
     * @param  string|list<string>  $input
     * @param  'float'|'base64'|Omitted  $encodingFormat
     */
    public function __construct(
        public string $model,
        public string|array $input,
        public string|Omitted $user = Omitted::Value,
        public string|Omitted $encodingFormat = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model' => $this->model,
            'input' => $this->input,
            'user' => $this->user,
            'encoding_format' => $this->encodingFormat,
        ];
    }
}
