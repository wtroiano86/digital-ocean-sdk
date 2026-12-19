<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Security;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateSecretRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $region,
        public stdClass $values,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'region' => $this->region,
            'values' => $this->values,
        ];
    }
}
