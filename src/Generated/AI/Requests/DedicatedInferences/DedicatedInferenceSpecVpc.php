<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DedicatedInferenceSpecVpc extends Fields
{
    public function __construct(
        public string $uuid,
    ) {}

    public function fields(): array
    {
        return [
            'uuid' => $this->uuid,
        ];
    }
}
