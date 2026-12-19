<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class NotificationChannelBinding extends Fields
{
    /**
     * @param  list<'SEVERITY_WARNING'|'SEVERITY_CRITICAL'>|Omitted  $notifyOn
     */
    public function __construct(
        public string $notificationChannelId,
        public array|Omitted $notifyOn = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'notification_channel_id' => $this->notificationChannelId,
            'notify_on' => $this->notifyOn,
        ];
    }
}
