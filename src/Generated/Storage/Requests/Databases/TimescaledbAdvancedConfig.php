<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TimescaledbAdvancedConfig extends Fields
{
    public function __construct(
        public int|Omitted $maxBackgroundWorkers = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'max_background_workers' => $this->maxBackgroundWorkers,
        ];
    }
}
