<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class NfsActionReassignParams extends Fields
{
    public function __construct(
        public string $oldVpcId,
        public string $newVpcId,
    ) {}

    public function fields(): array
    {
        return [
            'old_vpc_id' => $this->oldVpcId,
            'new_vpc_id' => $this->newVpcId,
        ];
    }
}
