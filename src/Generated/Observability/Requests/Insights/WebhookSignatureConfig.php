<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class WebhookSignatureConfig extends Fields
{
    public function __construct(
        public string|Omitted $secret = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'secret' => $this->secret,
        ];
    }
}
