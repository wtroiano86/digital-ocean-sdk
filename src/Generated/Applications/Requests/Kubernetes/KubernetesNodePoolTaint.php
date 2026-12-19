<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class KubernetesNodePoolTaint extends Fields
{
    /**
     * @param  'NoSchedule'|'PreferNoSchedule'|'NoExecute'|Omitted  $effect
     */
    public function __construct(
        public string|Omitted $key = Omitted::Value,
        public string|Omitted $value = Omitted::Value,
        public string|Omitted $effect = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'key' => $this->key,
            'value' => $this->value,
            'effect' => $this->effect,
        ];
    }
}
