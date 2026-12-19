<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class QueryFilter extends Fields
{
    /**
     * @param  'FILTER_OPERATOR_EQUAL'|'FILTER_OPERATOR_NOT_EQUAL'|'FILTER_OPERATOR_LESS_THAN'|'FILTER_OPERATOR_LESS_THAN_OR_EQUAL'|'FILTER_OPERATOR_GREATER_THAN'|'FILTER_OPERATOR_GREATER_THAN_OR_EQUAL'  $operator
     */
    public function __construct(
        public string $field,
        public string $operator,
        public string $value,
    ) {}

    public function fields(): array
    {
        return [
            'field' => $this->field,
            'operator' => $this->operator,
            'value' => $this->value,
        ];
    }
}
