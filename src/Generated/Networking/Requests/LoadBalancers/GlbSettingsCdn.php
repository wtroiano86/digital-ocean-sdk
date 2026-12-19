<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class GlbSettingsCdn extends Fields
{
    public function __construct(
        public bool|Omitted $isEnabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'is_enabled' => $this->isEnabled,
        ];
    }
}
