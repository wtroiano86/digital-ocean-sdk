<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabaseMetricsCredentials extends Fields
{
    public function __construct(
        public DatabasesBasicAuthCredentials|Omitted $credentials = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'credentials' => $this->credentials,
        ];
    }
}
