<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppLogDestinationDatadogSpec extends Fields
{
    public function __construct(
        public string $apiKey,
        public string|Omitted $endpoint = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'api_key' => $this->apiKey,
            'endpoint' => $this->endpoint,
        ];
    }
}
