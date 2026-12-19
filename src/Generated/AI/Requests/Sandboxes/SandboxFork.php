<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SandboxFork extends Fields
{
    public function __construct(
        public int $count,
    ) {}

    public function fields(): array
    {
        return [
            'count' => $this->count,
        ];
    }
}
