<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppLogDestinationOpenSearchSpecBasicAuth extends Fields
{
    public function __construct(
        public string|Omitted $user = Omitted::Value,
        public string|Omitted $password = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'user' => $this->user,
            'password' => $this->password,
        ];
    }
}
