<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class StartSessionUpgradeRequest extends Fields
{
    public function __construct(
        public string $toConfigId,
    ) {}

    public function fields(): array
    {
        return [
            'to_config_id' => $this->toConfigId,
        ];
    }
}
