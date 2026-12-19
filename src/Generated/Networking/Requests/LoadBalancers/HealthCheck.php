<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class HealthCheck extends Fields
{
    /**
     * @param  'http'|'https'|'tcp'|Omitted  $protocol
     */
    public function __construct(
        public string|Omitted $protocol = Omitted::Value,
        public int|Omitted $port = Omitted::Value,
        public string|Omitted $path = Omitted::Value,
        public int|Omitted $checkIntervalSeconds = Omitted::Value,
        public int|Omitted $responseTimeoutSeconds = Omitted::Value,
        public int|Omitted $unhealthyThreshold = Omitted::Value,
        public int|Omitted $healthyThreshold = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'protocol' => $this->protocol,
            'port' => $this->port,
            'path' => $this->path,
            'check_interval_seconds' => $this->checkIntervalSeconds,
            'response_timeout_seconds' => $this->responseTimeoutSeconds,
            'unhealthy_threshold' => $this->unhealthyThreshold,
            'healthy_threshold' => $this->healthyThreshold,
        ];
    }
}
