<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAlertSpec extends Fields
{
    /**
     * @param  'UNSPECIFIED_RULE'|'CPU_UTILIZATION'|'MEM_UTILIZATION'|'RESTART_COUNT'|'DEPLOYMENT_FAILED'|'DEPLOYMENT_LIVE'|'DOMAIN_FAILED'|'DOMAIN_LIVE'|'AUTOSCALE_FAILED'|'AUTOSCALE_SUCCEEDED'|'FUNCTIONS_ACTIVATION_COUNT'|'FUNCTIONS_AVERAGE_DURATION_MS'|'FUNCTIONS_ERROR_RATE_PER_MINUTE'|'FUNCTIONS_AVERAGE_WAIT_TIME_MS'|'FUNCTIONS_ERROR_COUNT'|'FUNCTIONS_GB_RATE_PER_SECOND'|'REQUESTS_PER_SECOND'|'REQUEST_DURATION_P95_MS'|Omitted  $rule
     * @param  'UNSPECIFIED_OPERATOR'|'GREATER_THAN'|'LESS_THAN'|Omitted  $operator
     * @param  'UNSPECIFIED_WINDOW'|'FIVE_MINUTES'|'TEN_MINUTES'|'THIRTY_MINUTES'|'ONE_HOUR'|Omitted  $window
     */
    public function __construct(
        public string|Omitted $rule = Omitted::Value,
        public bool|Omitted $disabled = Omitted::Value,
        public string|Omitted $operator = Omitted::Value,
        public float|Omitted $value = Omitted::Value,
        public string|Omitted $window = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'rule' => $this->rule,
            'disabled' => $this->disabled,
            'operator' => $this->operator,
            'value' => $this->value,
            'window' => $this->window,
        ];
    }
}
