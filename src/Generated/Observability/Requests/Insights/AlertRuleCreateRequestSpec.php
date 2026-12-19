<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AlertRuleCreateRequestSpec extends Fields
{
    /**
     * @param  list<NotificationChannelBinding>  $notificationChannels
     * @param  'RE_ALERT_DURATION_30M'|'RE_ALERT_DURATION_1H'|'RE_ALERT_DURATION_4H'|'RE_ALERT_DURATION_NEVER'|Omitted  $reAlertDuration
     */
    public function __construct(
        public string $name,
        public MetricsQuery $query,
        public AlertThresholds $thresholds,
        public array $notificationChannels,
        public AlertCondition|Omitted $condition = Omitted::Value,
        public string|Omitted $reAlertDuration = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'query' => $this->query,
            'thresholds' => $this->thresholds,
            'notification_channels' => $this->notificationChannels,
            'condition' => $this->condition,
            're_alert_duration' => $this->reAlertDuration,
        ];
    }
}
