<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogExportDestinationCreateRequest extends Fields
{
    /**
     * @param  list<LogExportHeaderWrite>|Omitted  $headers
     */
    public function __construct(
        public string $name,
        public string $endpoint,
        public array|Omitted $headers = Omitted::Value,
        public bool|Omitted $enabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'endpoint' => $this->endpoint,
            'headers' => $this->headers,
            'enabled' => $this->enabled,
        ];
    }
}
