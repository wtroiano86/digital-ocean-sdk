<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VpcSubnetRoutes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class RouteUpdate extends Fields
{
    /**
     * @param  list<string>  $targetUrns
     */
    public function __construct(
        public array $targetUrns,
    ) {}

    public function fields(): array
    {
        return [
            'target_urns' => $this->targetUrns,
        ];
    }
}
