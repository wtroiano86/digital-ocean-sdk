<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmAutoPause extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public string|Omitted $idleTimeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'idle_timeout' => $this->idleTimeout,
        ];
    }
}
