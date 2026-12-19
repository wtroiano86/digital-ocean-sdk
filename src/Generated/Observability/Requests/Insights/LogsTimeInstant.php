<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogsTimeInstant extends Fields
{
    public function __construct(
        public string|Omitted $absolute = Omitted::Value,
        public string|Omitted $relative = Omitted::Value,
        public string|Omitted $unixNano = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'absolute' => $this->absolute,
            'relative' => $this->relative,
            'unix_nano' => $this->unixNano,
        ];
    }
}
