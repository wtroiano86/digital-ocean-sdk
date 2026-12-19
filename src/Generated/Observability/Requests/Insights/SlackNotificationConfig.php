<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SlackNotificationConfig extends Fields
{
    public function __construct(
        public string $channel,
        public string|Omitted $webhookUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'channel' => $this->channel,
            'webhook_url' => $this->webhookUrl,
        ];
    }
}
