<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class NotificationChannelRequest extends Fields
{
    public function __construct(
        public string $name,
        public EmailNotificationConfig|Omitted $email = Omitted::Value,
        public SlackNotificationConfig|Omitted $slack = Omitted::Value,
        public WebhookNotificationConfig|Omitted $webhook = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'slack' => $this->slack,
            'webhook' => $this->webhook,
        ];
    }
}
