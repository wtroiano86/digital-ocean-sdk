<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogsFilterExpression extends Fields
{
    public function __construct(
        public LogsFilterCondition|Omitted $condition = Omitted::Value,
        public LogsFilterExpressionAnd|Omitted $and = Omitted::Value,
        public LogsFilterExpressionOr|Omitted $or = Omitted::Value,
        public LogsFilterExpression|Omitted $not = Omitted::Value,
        public LogsFilterExpressionTextSearch|Omitted $textSearch = Omitted::Value,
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
