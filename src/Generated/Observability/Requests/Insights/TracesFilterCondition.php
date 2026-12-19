<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TracesFilterCondition extends Fields
{
    /**
     * @param  'FILTER_OPERATOR_EQ'|'FILTER_OPERATOR_NEQ'|'FILTER_OPERATOR_IN'|'FILTER_OPERATOR_EXISTS'|'FILTER_OPERATOR_GTE'|'FILTER_OPERATOR_LTE'  $operator
     */
    public function __construct(
        public TracesFieldRef $field,
        public string $operator,
        public TracesFilterValue|Omitted $value = Omitted::Value,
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
