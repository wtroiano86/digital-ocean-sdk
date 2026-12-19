<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AsyncInvokeRequestTagsItem extends Fields
{
    public function __construct(
        public string $key,
        public string $value,
    ) {}

    public function fields(): array
    {
        return [
            'key' => $this->key,
            'value' => $this->value,
        ];
    }
}
