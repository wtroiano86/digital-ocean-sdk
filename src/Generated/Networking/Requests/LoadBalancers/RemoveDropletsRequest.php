<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class RemoveDropletsRequest extends Fields
{
    /**
     * @param  list<int>  $dropletIds
     */
    public function __construct(
        public array $dropletIds,
    ) {}

    public function fields(): array
    {
        return [
            'droplet_ids' => $this->dropletIds,
        ];
    }
}
