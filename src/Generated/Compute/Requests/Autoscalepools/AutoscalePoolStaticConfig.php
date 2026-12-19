<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Autoscalepools;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AutoscalePoolStaticConfig extends Fields
{
    public function __construct(
        public int $targetNumberInstances,
    ) {}

    public function fields(): array
    {
        return [
            'target_number_instances' => $this->targetNumberInstances,
        ];
    }
}
