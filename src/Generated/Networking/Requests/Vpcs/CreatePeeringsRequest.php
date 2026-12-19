<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreatePeeringsRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $vpcId,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'vpc_id' => $this->vpcId,
        ];
    }
}
