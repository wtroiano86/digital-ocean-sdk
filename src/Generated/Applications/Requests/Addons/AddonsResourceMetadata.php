<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Addons;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AddonsResourceMetadata extends Fields
{
    public function __construct(
        public string $name,
        public string|bool $value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'value' => $this->value,
        ];
    }
}
