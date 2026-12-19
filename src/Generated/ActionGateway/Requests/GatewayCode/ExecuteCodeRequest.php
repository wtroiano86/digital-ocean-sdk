<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayCode;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ExecuteCodeRequest extends Fields
{
    public function __construct(
        public string $code,
    ) {}

    public function fields(): array
    {
        return [
            'code' => $this->code,
        ];
    }
}
