<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class Database extends Fields
{
    public function __construct(
        public string $name,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
