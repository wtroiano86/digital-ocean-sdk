<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateCronConfig extends Fields
{
    public function __construct(
        public string $cronExpr,
        public string $timezone,
    ) {}

    public function fields(): array
    {
        return [
            'cron_expr' => $this->cronExpr,
            'timezone' => $this->timezone,
        ];
    }
}
