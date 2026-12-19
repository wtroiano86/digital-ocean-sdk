<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ReservedIPs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ReservedIpCreate1 extends Fields
{
    public function __construct(
        public string $region,
        public string|Omitted $projectId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'region' => $this->region,
            'project_id' => $this->projectId,
        ];
    }
}
