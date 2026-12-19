<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ResourceSignalsUpdateRequest extends Fields
{
    public function __construct(
        public string|Omitted $region = Omitted::Value,
        public bool|Omitted $metrics = Omitted::Value,
        public bool|Omitted $logs = Omitted::Value,
        public bool|Omitted $traces = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'region' => $this->region,
            'metrics' => $this->metrics,
            'logs' => $this->logs,
            'traces' => $this->traces,
        ];
    }
}
