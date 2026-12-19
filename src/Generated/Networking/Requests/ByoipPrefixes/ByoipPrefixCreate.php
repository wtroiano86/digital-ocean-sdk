<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ByoipPrefixes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ByoipPrefixCreate extends Fields
{
    public function __construct(
        public string $prefix,
        public string $region,
        public string $signature,
    ) {}

    public function fields(): array
    {
        return [
            'prefix' => $this->prefix,
            'region' => $this->region,
            'signature' => $this->signature,
        ];
    }
}
