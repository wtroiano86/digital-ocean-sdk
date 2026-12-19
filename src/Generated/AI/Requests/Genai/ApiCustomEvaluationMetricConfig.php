<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCustomEvaluationMetricConfig extends Fields
{
    /**
     * @param  'EVALUATION_METRIC_TURN_TYPE_UNSPECIFIED'|'EVALUATION_METRIC_TURN_TYPE_SINGLE_TURN'|'EVALUATION_METRIC_TURN_TYPE_MULTI_TURN'|Omitted  $turnType
     */
    public function __construct(
        public string|Omitted $createdAt = Omitted::Value,
        public string|Omitted $deletedAt = Omitted::Value,
        public bool|Omitted $requiresGroundTruth = Omitted::Value,
        public string|Omitted $scoringPrompt = Omitted::Value,
        public string|Omitted $turnType = Omitted::Value,
        public string|Omitted $updatedAt = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'created_at' => $this->createdAt,
            'deleted_at' => $this->deletedAt,
            'requires_ground_truth' => $this->requiresGroundTruth,
            'scoring_prompt' => $this->scoringPrompt,
            'turn_type' => $this->turnType,
            'updated_at' => $this->updatedAt,
        ];
    }
}
