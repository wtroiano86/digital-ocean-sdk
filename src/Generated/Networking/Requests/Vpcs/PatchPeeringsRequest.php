<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PatchPeeringsRequest extends Fields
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
