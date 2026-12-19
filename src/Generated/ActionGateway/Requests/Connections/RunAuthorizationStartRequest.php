<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RunAuthorizationStartRequest extends Fields
{
    public function __construct(
        public bool|Omitted $triggerOnepick = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'trigger_onepick' => $this->triggerOnepick,
        ];
    }
}
