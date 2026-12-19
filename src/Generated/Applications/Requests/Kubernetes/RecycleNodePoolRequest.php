<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RecycleNodePoolRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $nodes
     */
    public function __construct(
        public array|Omitted $nodes = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'nodes' => $this->nodes,
        ];
    }
}
