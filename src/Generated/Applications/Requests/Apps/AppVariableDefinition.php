<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppVariableDefinition extends Fields
{
    /**
     * @param  'UNSET'|'RUN_TIME'|'BUILD_TIME'|'RUN_AND_BUILD_TIME'|Omitted  $scope
     * @param  'GENERAL'|'SECRET'|Omitted  $type
     */
    public function __construct(
        public string $key,
        public string|Omitted $scope = Omitted::Value,
        public string|Omitted $type = Omitted::Value,
        public string|Omitted $value = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'key' => $this->key,
            'scope' => $this->scope,
            'type' => $this->type,
            'value' => $this->value,
        ];
    }
}
