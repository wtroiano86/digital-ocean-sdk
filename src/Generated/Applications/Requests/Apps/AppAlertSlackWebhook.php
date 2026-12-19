<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAlertSlackWebhook extends Fields
{
    public function __construct(
        public string|Omitted $url = Omitted::Value,
        public string|Omitted $channel = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'url' => $this->url,
            'channel' => $this->channel,
        ];
    }
}
