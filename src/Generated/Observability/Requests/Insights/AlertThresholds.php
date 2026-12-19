<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AlertThresholds extends Fields
{
    /**
     * @param  'THRESHOLD_OPERATOR_EQUAL'|'THRESHOLD_OPERATOR_LESS_THAN_OR_EQUAL'|'THRESHOLD_OPERATOR_LESS_THAN'|'THRESHOLD_OPERATOR_GREATER_THAN'|'THRESHOLD_OPERATOR_GREATER_THAN_OR_EQUAL'|'THRESHOLD_OPERATOR_NOT_EQUAL'  $operator
     */
    public function __construct(
        public string $operator,
        public float|Omitted $warning = Omitted::Value,
        public float|Omitted $critical = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'operator' => $this->operator,
            'warning' => $this->warning,
            'critical' => $this->critical,
        ];
    }
}
