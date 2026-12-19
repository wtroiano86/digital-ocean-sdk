<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class WriteExecStdinRequest extends Fields
{
    public function __construct(
        public int $offset,
        public string|Omitted $data = Omitted::Value,
        public bool|Omitted $eof = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'offset' => $this->offset,
            'data' => $this->data,
            'eof' => $this->eof,
        ];
    }
}
