<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DatadogLogsink extends Fields
{
    public function __construct(
        public string $site,
        public string $datadogApiKey,
    ) {}

    public function fields(): array
    {
        return [
            'site' => $this->site,
            'datadog_api_key' => $this->datadogApiKey,
        ];
    }
}
