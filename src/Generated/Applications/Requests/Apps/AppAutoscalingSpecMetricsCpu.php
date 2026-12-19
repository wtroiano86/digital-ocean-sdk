<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAutoscalingSpecMetricsCpu extends Fields
{
    public function __construct(
        public int|Omitted $percent = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'percent' => $this->percent,
        ];
    }
}
