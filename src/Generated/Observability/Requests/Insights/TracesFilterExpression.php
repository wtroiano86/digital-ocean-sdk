<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TracesFilterExpression extends Fields
{
    public function __construct(
        public TracesFilterCondition|Omitted $condition = Omitted::Value,
        public TracesFilterExpressionAnd|Omitted $and = Omitted::Value,
        public TracesFilterExpressionOr|Omitted $or = Omitted::Value,
        public TracesFilterExpression|Omitted $not = Omitted::Value,
        public TracesFilterExpressionTextSearch|Omitted $textSearch = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'condition' => $this->condition,
            'and' => $this->and,
            'or' => $this->or,
            'not' => $this->not,
            'text_search' => $this->textSearch,
        ];
    }
}
