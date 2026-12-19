<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class LogsFilterExpressionAnd extends Fields
{
    /**
     * @param  list<LogsFilterExpression>  $expressions
     */
    public function __construct(
        public array $expressions,
    ) {}

    public function fields(): array
    {
        return [
            'expressions' => $this->expressions,
        ];
    }
}
