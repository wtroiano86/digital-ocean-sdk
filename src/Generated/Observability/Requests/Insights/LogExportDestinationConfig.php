<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogExportDestinationConfig extends Fields
{
    /**
     * @param  list<LogExportHeaderWrite>|Omitted  $headers
     */
    public function __construct(
        public string $endpoint,
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $headers = Omitted::Value,
        public bool|Omitted $enabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'endpoint' => $this->endpoint,
            'name' => $this->name,
            'headers' => $this->headers,
            'enabled' => $this->enabled,
        ];
    }
}
