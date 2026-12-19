<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class WebhookBearerToken extends Fields
{
    public function __construct(
        public string|Omitted $token = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'token' => $this->token,
        ];
    }
}
