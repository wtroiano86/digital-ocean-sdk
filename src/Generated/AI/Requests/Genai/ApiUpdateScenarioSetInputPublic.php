<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateScenarioSetInputPublic extends Fields
{
    /**
     * @param  list<ApiScenario>|Omitted  $scenarios
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $scenarioSetUuid = Omitted::Value,
        public array|Omitted $scenarios = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'scenario_set_uuid' => $this->scenarioSetUuid,
            'scenarios' => $this->scenarios,
        ];
    }
}
