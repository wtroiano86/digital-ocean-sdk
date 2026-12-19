<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class OpensearchConfigRequestCredentials extends Fields
{
    public function __construct(
        public string|Omitted $username = Omitted::Value,
        public string|Omitted $password = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
