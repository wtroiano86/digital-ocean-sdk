<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateEvaluationTestCaseInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $datasetUuid = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public ApiEvaluationTestCaseMetricList|Omitted $metrics = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public ApiStarMetric|Omitted $starMetric = Omitted::Value,
        public string|Omitted $testCaseUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'dataset_uuid' => $this->datasetUuid,
            'description' => $this->description,
            'metrics' => $this->metrics,
            'name' => $this->name,
            'star_metric' => $this->starMetric,
            'test_case_uuid' => $this->testCaseUuid,
        ];
    }
}
