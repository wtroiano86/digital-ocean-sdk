<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $region,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $ipRange = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'region' => $this->region,
            'description' => $this->description,
            'ip_range' => $this->ipRange,
        ];
    }
}
