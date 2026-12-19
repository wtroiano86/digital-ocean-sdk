<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SlackOutputWrite extends Fields
{
    public function __construct(
        public string $webhookUrl,
    ) {}

    public function fields(): array
    {
        return [
            'webhook_url' => $this->webhookUrl,
        ];
    }
}
