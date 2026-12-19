<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\SshKeys;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SshKeys extends Fields
{
    public function __construct(
        public string $publicKey,
        public string $name,
    ) {}

    public function fields(): array
    {
        return [
            'public_key' => $this->publicKey,
            'name' => $this->name,
        ];
    }
}
