<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateCustomEvaluationMetricInputPublic extends Fields
{
    public function __construct(
        public ApiCustomEvaluationMetricConfig|Omitted $config = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $metricName = Omitted::Value,
        public string|Omitted $metricUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'config' => $this->config,
            'description' => $this->description,
            'metric_name' => $this->metricName,
            'metric_uuid' => $this->metricUuid,
        ];
    }
}
