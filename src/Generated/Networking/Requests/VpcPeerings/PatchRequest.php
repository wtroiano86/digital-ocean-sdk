<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VpcPeerings;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PatchRequest extends Fields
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
