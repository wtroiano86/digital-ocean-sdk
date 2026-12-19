<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxExecStdin extends Fields
{
    public function __construct(
        public string|Omitted $data = Omitted::Value,
        public string|Omitted $offset = Omitted::Value,
        public bool|Omitted $eof = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'data' => $this->data,
            'offset' => $this->offset,
            'eof' => $this->eof,
        ];
    }
}
