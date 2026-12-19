<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\MicrovmAccessTokens;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmAccessTokenCreate extends Fields
{
    public function __construct(
        public string $name,
        public int|Omitted $expiresInSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'expires_in_seconds' => $this->expiresInSeconds,
        ];
    }
}
