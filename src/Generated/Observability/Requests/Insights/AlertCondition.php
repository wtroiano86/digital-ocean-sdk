<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AlertCondition extends Fields
{
    /**
     * @param  'EVALUATION_WINDOW_1M'|'EVALUATION_WINDOW_5M'|'EVALUATION_WINDOW_10M'|'EVALUATION_WINDOW_15M'|'EVALUATION_WINDOW_30M'|'EVALUATION_WINDOW_1H'|Omitted  $window
     */
    public function __construct(
        public string|Omitted $window = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'window' => $this->window,
        ];
    }
}
