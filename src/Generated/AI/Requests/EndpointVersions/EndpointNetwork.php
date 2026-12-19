<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointNetwork extends Fields
{
    public function __construct(
        public string|Omitted $vpcUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'vpcUuid' => $this->vpcUuid,
        ];
    }
}
