<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class Domains extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public bool|Omitted $isManaged = Omitted::Value,
        public string|Omitted $certificateId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'is_managed' => $this->isManaged,
            'certificate_id' => $this->certificateId,
        ];
    }
}
