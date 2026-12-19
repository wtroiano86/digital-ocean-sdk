<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiStarMetric extends Fields
{
    public function __construct(
        public string|Omitted $metricUuid = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public float|Omitted $successThreshold = Omitted::Value,
        public int|Omitted $successThresholdPct = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'metric_uuid' => $this->metricUuid,
            'name' => $this->name,
            'success_threshold' => $this->successThreshold,
            'success_threshold_pct' => $this->successThresholdPct,
        ];
    }
}
