<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateCheckpointRequest extends Fields
{
    public function __construct(
        public string|Omitted $label = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'label' => $this->label,
        ];
    }
}
