<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppServiceSpecTermination extends Fields
{
    public function __construct(
        public int|Omitted $drainSeconds = Omitted::Value,
        public int|Omitted $gracePeriodSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'drain_seconds' => $this->drainSeconds,
            'grace_period_seconds' => $this->gracePeriodSeconds,
        ];
    }
}
