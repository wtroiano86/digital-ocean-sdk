<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AlertRuleCreateRequest extends Fields
{
    /**
     * @param  'ALERT_RULE_STATUS_ACTIVE'|'ALERT_RULE_STATUS_PAUSED'|Omitted  $status
     */
    public function __construct(
        public AlertRuleCreateRequestSpec $spec,
        public string|Omitted $status = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'spec' => $this->spec,
            'status' => $this->status,
        ];
    }
}
