<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Domains;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class Domain extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $ipAddress = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'ip_address' => $this->ipAddress,
        ];
    }
}
