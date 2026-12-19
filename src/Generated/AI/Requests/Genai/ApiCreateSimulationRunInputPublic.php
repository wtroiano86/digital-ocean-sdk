<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateSimulationRunInputPublic extends Fields
{
    public function __construct(
        public ApiCandidateAgentConfig|Omitted $agentConfig = Omitted::Value,
        public ApiSimulationEvaluationConfig|Omitted $evaluationConfig = Omitted::Value,
        public int|Omitted $explorationBudget = Omitted::Value,
        public string|Omitted $judgeModelUuid = Omitted::Value,
        public int|Omitted $maxTurns = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $scenarioSetUuid = Omitted::Value,
        public stdClass|Omitted $userSimulatorConfig = Omitted::Value,
        public string|Omitted $userSimulatorModelUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_config' => $this->agentConfig,
            'evaluation_config' => $this->evaluationConfig,
            'exploration_budget' => $this->explorationBudget,
            'judge_model_uuid' => $this->judgeModelUuid,
            'max_turns' => $this->maxTurns,
            'name' => $this->name,
            'scenario_set_uuid' => $this->scenarioSetUuid,
            'user_simulator_config' => $this->userSimulatorConfig,
            'user_simulator_model_uuid' => $this->userSimulatorModelUuid,
        ];
    }
}
