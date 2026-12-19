<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class WebhookNotificationConfig extends Fields
{
    public function __construct(
        public string $url,
        public WebhookBasicAuth|Omitted $basicAuth = Omitted::Value,
        public WebhookBearerToken|Omitted $bearerToken = Omitted::Value,
        public stdClass|Omitted $headers = Omitted::Value,
        public WebhookSignatureConfig|Omitted $signature = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'url' => $this->url,
            'basic_auth' => $this->basicAuth,
            'bearer_token' => $this->bearerToken,
            'headers' => $this->headers,
            'signature' => $this->signature,
        ];
    }
}
