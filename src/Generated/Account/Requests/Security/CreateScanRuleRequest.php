<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Security;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateScanRuleRequest extends Fields
{
    public function __construct(
        public string|Omitted $resource = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'resource' => $this->resource,
        ];
    }
}
