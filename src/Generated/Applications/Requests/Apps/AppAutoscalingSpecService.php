<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppAutoscalingSpecService extends Fields
{
    public function __construct(
        public int|Omitted $minInstanceCount = Omitted::Value,
        public int|Omitted $maxInstanceCount = Omitted::Value,
        public AppAutoscalingSpecServiceMetrics|Omitted $metrics = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'min_instance_count' => $this->minInstanceCount,
            'max_instance_count' => $this->maxInstanceCount,
            'metrics' => $this->metrics,
        ];
    }
}
