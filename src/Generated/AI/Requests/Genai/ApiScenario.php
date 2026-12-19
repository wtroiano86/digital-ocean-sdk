<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiScenario extends Fields
{
    /**
     * @param  list<string>|Omitted  $stoppingCriteria
     */
    public function __construct(
        public string|Omitted $description = Omitted::Value,
        public int|Omitted $explorationBudget = Omitted::Value,
        public int|Omitted $maxTurns = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $scenarioUuid = Omitted::Value,
        public array|Omitted $stoppingCriteria = Omitted::Value,
        public string|Omitted $userPersona = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'description' => $this->description,
            'exploration_budget' => $this->explorationBudget,
            'max_turns' => $this->maxTurns,
            'name' => $this->name,
            'scenario_uuid' => $this->scenarioUuid,
            'stopping_criteria' => $this->stoppingCriteria,
            'user_persona' => $this->userPersona,
        ];
    }
}
