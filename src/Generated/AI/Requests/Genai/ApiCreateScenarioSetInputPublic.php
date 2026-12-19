<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateScenarioSetInputPublic extends Fields
{
    /**
     * @param  list<ApiScenario>|Omitted  $scenarios
     */
    public function __construct(
        public ApiFileUploadDataSource|Omitted $fileUploadScenarioSet = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $scenarios = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'file_upload_scenario_set' => $this->fileUploadScenarioSet,
            'name' => $this->name,
            'scenarios' => $this->scenarios,
        ];
    }
}
