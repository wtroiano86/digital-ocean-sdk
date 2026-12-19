<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SpansFilterExpression extends Fields
{
    public function __construct(
        public SpansFilterCondition|Omitted $condition = Omitted::Value,
        public SpansFilterExpressionAnd|Omitted $and = Omitted::Value,
        public SpansFilterExpressionOr|Omitted $or = Omitted::Value,
        public SpansFilterExpression|Omitted $not = Omitted::Value,
        public SpansFilterExpressionTextSearch|Omitted $textSearch = Omitted::Value,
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
