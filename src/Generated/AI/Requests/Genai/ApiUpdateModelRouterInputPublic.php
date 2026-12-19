<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateModelRouterInputPublic extends Fields
{
    /**
     * @param  list<stdClass>|Omitted  $fallbackModels
     * @param  list<ApiModelRouterTaskPolicy>|Omitted  $policies
     * @param  list<string>|Omitted  $regions
     */
    public function __construct(
        public string|Omitted $description = Omitted::Value,
        public array|Omitted $fallbackModels = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $policies = Omitted::Value,
        public array|Omitted $regions = Omitted::Value,
        public string|Omitted $uuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'description' => $this->description,
            'fallback_models' => $this->fallbackModels,
            'name' => $this->name,
            'policies' => $this->policies,
            'regions' => $this->regions,
            'uuid' => $this->uuid,
        ];
    }
}
