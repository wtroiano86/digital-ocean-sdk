<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiGenerateScenarioSetInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $generatorModelUuid = Omitted::Value,
        public string|Omitted $goalDescription = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public int|Omitted $numScenarios = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'generator_model_uuid' => $this->generatorModelUuid,
            'goal_description' => $this->goalDescription,
            'name' => $this->name,
            'num_scenarios' => $this->numScenarios,
        ];
    }
}
