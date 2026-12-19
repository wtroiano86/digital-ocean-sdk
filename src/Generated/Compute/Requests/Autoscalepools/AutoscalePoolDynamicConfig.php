<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Autoscalepools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AutoscalePoolDynamicConfig extends Fields
{
    public function __construct(
        public int $minInstances,
        public int $maxInstances,
        public float|Omitted $targetCpuUtilization = Omitted::Value,
        public float|Omitted $targetMemoryUtilization = Omitted::Value,
        public int|Omitted $cooldownMinutes = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'min_instances' => $this->minInstances,
            'max_instances' => $this->maxInstances,
            'target_cpu_utilization' => $this->targetCpuUtilization,
            'target_memory_utilization' => $this->targetMemoryUtilization,
            'cooldown_minutes' => $this->cooldownMinutes,
        ];
    }
}
