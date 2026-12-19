<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppInsightsSpec extends Fields
{
    public function __construct(
        public AppInsightsSpecLogs|Omitted $logs = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'logs' => $this->logs,
        ];
    }
}
