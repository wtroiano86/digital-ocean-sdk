<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAutoscalingSpecMetrics extends Fields
{
    public function __construct(
        public AppAutoscalingSpecMetricsCpu|Omitted $cpu = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cpu' => $this->cpu,
        ];
    }
}
