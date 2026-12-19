<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiSimulationEvaluationConfig extends Fields
{
    /**
     * @param  list<string>|Omitted  $metricUuids
     */
    public function __construct(
        public array|Omitted $metricUuids = Omitted::Value,
        public ApiStarMetric|Omitted $starMetric = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'metric_uuids' => $this->metricUuids,
            'star_metric' => $this->starMetric,
        ];
    }
}
