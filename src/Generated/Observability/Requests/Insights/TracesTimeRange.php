<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class TracesTimeRange extends Fields
{
    public function __construct(
        public TracesTimeInstant $from,
        public TracesTimeInstant $to,
    ) {}

    public function fields(): array
    {
        return [
            'from' => $this->from,
            'to' => $this->to,
        ];
    }
}
