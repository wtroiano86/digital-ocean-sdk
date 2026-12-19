<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ReservedIPs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ReservedIpCreate0 extends Fields
{
    public function __construct(
        public int $dropletId,
    ) {}

    public function fields(): array
    {
        return [
            'droplet_id' => $this->dropletId,
        ];
    }
}
