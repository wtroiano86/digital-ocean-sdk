<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ReservedIPv6;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ReservedIpv6Create extends Fields
{
    public function __construct(
        public string $regionSlug,
    ) {}

    public function fields(): array
    {
        return [
            'region_slug' => $this->regionSlug,
        ];
    }
}
