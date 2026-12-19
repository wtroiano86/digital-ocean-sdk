<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SandboxExecResize extends Fields
{
    public function __construct(
        public int $rows,
        public int $cols,
    ) {}

    public function fields(): array
    {
        return [
            'rows' => $this->rows,
            'cols' => $this->cols,
        ];
    }
}
