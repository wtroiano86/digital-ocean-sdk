<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VpcSubnets;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VpcSubnetCreate extends Fields
{
    public function __construct(
        public string $name,
        public string|Omitted $ipRange = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'ip_range' => $this->ipRange,
        ];
    }
}
