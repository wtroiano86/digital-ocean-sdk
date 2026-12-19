<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateVideoRequest extends Fields
{
    public function __construct(
        public string $model,
        public string $prompt,
        public string|Omitted $size = Omitted::Value,
        public int|Omitted $fps = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model' => $this->model,
            'prompt' => $this->prompt,
            'size' => $this->size,
            'fps' => $this->fps,
        ];
    }
}
