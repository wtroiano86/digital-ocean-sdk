<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxUpdate extends Fields
{
    public function __construct(
        public int|Omitted $maxTimeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'max_timeout_seconds' => $this->maxTimeoutSeconds,
        ];
    }
}
