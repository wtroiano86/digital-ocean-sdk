<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SandboxAgentToolAuth extends Fields
{
    public function __construct(
        public string $header,
        public string $secret,
    ) {}

    public function fields(): array
    {
        return [
            'header' => $this->header,
            'secret' => $this->secret,
        ];
    }
}
