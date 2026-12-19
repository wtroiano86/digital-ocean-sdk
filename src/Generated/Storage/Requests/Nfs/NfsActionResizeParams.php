<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class NfsActionResizeParams extends Fields
{
    public function __construct(
        public int $sizeGib,
    ) {}

    public function fields(): array
    {
        return [
            'size_gib' => $this->sizeGib,
        ];
    }
}
