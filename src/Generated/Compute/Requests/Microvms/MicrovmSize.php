<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MicrovmSize extends Fields
{
    public function __construct(
        public int $cpu,
        public int $memory,
    ) {}

    public function fields(): array
    {
        return [
            'cpu' => $this->cpu,
            'memory' => $this->memory,
        ];
    }
}
