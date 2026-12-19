<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppServiceSpecHealthCheck extends Fields
{
    public function __construct(
        public int|Omitted $failureThreshold = Omitted::Value,
        public int|Omitted $port = Omitted::Value,
        public string|Omitted $httpPath = Omitted::Value,
        public int|Omitted $initialDelaySeconds = Omitted::Value,
        public int|Omitted $periodSeconds = Omitted::Value,
        public int|Omitted $successThreshold = Omitted::Value,
        public int|Omitted $timeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'failure_threshold' => $this->failureThreshold,
            'port' => $this->port,
            'http_path' => $this->httpPath,
            'initial_delay_seconds' => $this->initialDelaySeconds,
            'period_seconds' => $this->periodSeconds,
            'success_threshold' => $this->successThreshold,
            'timeout_seconds' => $this->timeoutSeconds,
        ];
    }
}
