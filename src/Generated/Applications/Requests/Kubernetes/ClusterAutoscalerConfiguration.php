<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ClusterAutoscalerConfiguration extends Fields
{
    /**
     * @param  list<'random'|'priority'|'least_waste'>|Omitted  $expanders
     */
    public function __construct(
        public float|Omitted $scaleDownUtilizationThreshold = Omitted::Value,
        public string|Omitted $scaleDownUnneededTime = Omitted::Value,
        public array|Omitted $expanders = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'scale_down_utilization_threshold' => $this->scaleDownUtilizationThreshold,
            'scale_down_unneeded_time' => $this->scaleDownUnneededTime,
            'expanders' => $this->expanders,
        ];
    }
}
