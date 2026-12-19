<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAutoscalingSpecServiceMetrics extends Fields
{
    public function __construct(
        public AppAutoscalingSpecServiceMetricsRequestsPerSecond|Omitted $requestsPerSecond = Omitted::Value,
        public AppAutoscalingSpecServiceMetricsRequestDuration|Omitted $requestDuration = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'requests_per_second' => $this->requestsPerSecond,
            'request_duration' => $this->requestDuration,
        ];
    }
}
