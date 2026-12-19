<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VpcSubnetRoutes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class RouteCreate extends Fields
{
    /**
     * @param  list<string>  $targetUrns
     */
    public function __construct(
        public string $destinationCidr,
        public array $targetUrns,
    ) {}

    public function fields(): array
    {
        return [
            'destination_cidr' => $this->destinationCidr,
            'target_urns' => $this->targetUrns,
        ];
    }
}
