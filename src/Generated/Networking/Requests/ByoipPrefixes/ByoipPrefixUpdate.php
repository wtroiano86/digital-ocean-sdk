<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ByoipPrefixes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ByoipPrefixUpdate extends Fields
{
    public function __construct(
        public bool|Omitted $advertise = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'advertise' => $this->advertise,
        ];
    }
}
