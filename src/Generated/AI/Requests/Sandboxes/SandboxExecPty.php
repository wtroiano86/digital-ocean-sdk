<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxExecPty extends Fields
{
    public function __construct(
        public int|Omitted $rows = Omitted::Value,
        public int|Omitted $cols = Omitted::Value,
        public string|Omitted $term = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'rows' => $this->rows,
            'cols' => $this->cols,
            'term' => $this->term,
        ];
    }
}
