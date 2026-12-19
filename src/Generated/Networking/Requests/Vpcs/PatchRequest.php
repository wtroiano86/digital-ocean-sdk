<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Vpcs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PatchRequest extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public bool|Omitted $default = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'default' => $this->default,
        ];
    }
}
