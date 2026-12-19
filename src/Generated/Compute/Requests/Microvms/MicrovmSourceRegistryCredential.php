<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MicrovmSourceRegistryCredential extends Fields
{
    public function __construct(
        public string $username,
        public string $password,
    ) {}

    public function fields(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
