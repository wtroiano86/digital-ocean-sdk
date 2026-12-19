<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class LogExportDestinationTestRequest extends Fields
{
    public function __construct(
        public LogExportDestinationConfig $destinationConfig,
    ) {}

    public function fields(): array
    {
        return [
            'destination_config' => $this->destinationConfig,
        ];
    }
}
