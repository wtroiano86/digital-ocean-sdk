<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabasesBasicAuthCredentials extends Fields
{
    public function __construct(
        public string|Omitted $basicAuthUsername = Omitted::Value,
        public string|Omitted $basicAuthPassword = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'basic_auth_username' => $this->basicAuthUsername,
            'basic_auth_password' => $this->basicAuthPassword,
        ];
    }
}
