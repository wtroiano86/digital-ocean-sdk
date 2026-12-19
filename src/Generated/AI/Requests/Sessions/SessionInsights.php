<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sessions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SessionInsights extends Fields
{
    public function __construct(
        public bool|null|Omitted $metrics = Omitted::Value,
        public bool|null|Omitted $logs = Omitted::Value,
        public bool|null|Omitted $traces = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'metrics' => $this->metrics,
            'logs' => $this->logs,
            'traces' => $this->traces,
        ];
    }
}
