<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateEvaluationTestCaseInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $metrics
     */
    public function __construct(
        public string|Omitted $agentWorkspaceName = Omitted::Value,
        public string|Omitted $datasetUuid = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public array|Omitted $metrics = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public ApiStarMetric|Omitted $starMetric = Omitted::Value,
        public string|Omitted $workspaceUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_workspace_name' => $this->agentWorkspaceName,
            'dataset_uuid' => $this->datasetUuid,
            'description' => $this->description,
            'metrics' => $this->metrics,
            'name' => $this->name,
            'star_metric' => $this->starMetric,
            'workspace_uuid' => $this->workspaceUuid,
        ];
    }
}
