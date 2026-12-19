<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class LogsTimeRange extends Fields
{
    public function __construct(
        public LogsTimeInstant $from,
        public LogsTimeInstant $to,
    ) {}

    public function fields(): array
    {
        return [
            'from' => $this->from,
            'to' => $this->to,
        ];
    }
}
