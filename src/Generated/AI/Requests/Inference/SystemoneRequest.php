<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;

final readonly class SystemoneRequest extends Fields
{
    public function __construct(
        public string $state,
        public string $model,
        public stdClass $questions,
    ) {}

    public function fields(): array
    {
        return [
            'state' => $this->state,
            'model' => $this->model,
            'questions' => $this->questions,
        ];
    }
}
