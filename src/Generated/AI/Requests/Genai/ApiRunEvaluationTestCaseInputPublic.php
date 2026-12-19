<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiRunEvaluationTestCaseInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $agentDeploymentNames
     * @param  list<string>|Omitted  $agentUuids
     */
    public function __construct(
        public array|Omitted $agentDeploymentNames = Omitted::Value,
        public array|Omitted $agentUuids = Omitted::Value,
        public string|Omitted $runName = Omitted::Value,
        public string|Omitted $testCaseUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_deployment_names' => $this->agentDeploymentNames,
            'agent_uuids' => $this->agentUuids,
            'run_name' => $this->runName,
            'test_case_uuid' => $this->testCaseUuid,
        ];
    }
}
