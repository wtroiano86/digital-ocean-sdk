<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class KubernetesNodePool extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     * @param  list<KubernetesNodePoolTaint>|Omitted  $taints
     * @param  'AMD_PARTITION_MODE_SPX_NPS1'|'AMD_PARTITION_MODE_DPX_NPS2'|Omitted  $gpuPartitionMode
     */
    public function __construct(
        public string $size,
        public string $name,
        public int $count,
        public array|Omitted $tags = Omitted::Value,
        public stdClass|null|Omitted $labels = Omitted::Value,
        public array|Omitted $taints = Omitted::Value,
        public bool|Omitted $autoScale = Omitted::Value,
        public int|Omitted $minNodes = Omitted::Value,
        public int|Omitted $maxNodes = Omitted::Value,
        public string|Omitted $gpuPartitionMode = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'size' => $this->size,
            'name' => $this->name,
            'count' => $this->count,
            'tags' => $this->tags,
            'labels' => $this->labels,
            'taints' => $this->taints,
            'auto_scale' => $this->autoScale,
            'min_nodes' => $this->minNodes,
            'max_nodes' => $this->maxNodes,
            'gpu_partition_mode' => $this->gpuPartitionMode,
        ];
    }
}
