<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Uptime;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class NotificationSlackItem extends Fields
{
    public function __construct(
        public string $channel,
        public string $url,
    ) {}

    public function fields(): array
    {
        return [
            'channel' => $this->channel,
            'url' => $this->url,
        ];
    }
}
