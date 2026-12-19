<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SpansFilterField extends Fields
{
    /**
     * @param  'FIELD_SCOPE_RESOURCE'|'FIELD_SCOPE_ATTRIBUTES'|'resource'|'resource.attributes'|'attribute'|'attributes'|'span.attributes'|Omitted  $scope
     */
    public function __construct(
        public string $name,
        public string|Omitted $scope = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'scope' => $this->scope,
        ];
    }
}
