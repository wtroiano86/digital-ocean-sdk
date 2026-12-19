<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DatabaseMaintenanceWindow extends Fields
{
    public function __construct(
        public string $day,
        public string $hour,
    ) {}

    public function fields(): array
    {
        return [
            'day' => $this->day,
            'hour' => $this->hour,
        ];
    }
}
