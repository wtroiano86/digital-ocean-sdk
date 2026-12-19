<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Functions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateNamespace extends Fields
{
    public function __construct(
        public string $region,
        public string $label,
    ) {}

    public function fields(): array
    {
        return [
            'region' => $this->region,
            'label' => $this->label,
        ];
    }
}
