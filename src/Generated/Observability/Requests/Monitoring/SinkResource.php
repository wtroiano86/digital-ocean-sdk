<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SinkResource extends Fields
{
    public function __construct(
        public string $urn,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'urn' => $this->urn,
            'name' => $this->name,
        ];
    }
}
