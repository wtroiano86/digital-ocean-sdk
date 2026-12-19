<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabaseStorageAutoscaleParams extends Fields
{
    public function __construct(
        public bool $enabled,
        public int|Omitted $thresholdPercent = Omitted::Value,
        public int|Omitted $incrementGib = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'threshold_percent' => $this->thresholdPercent,
            'increment_gib' => $this->incrementGib,
        ];
    }
}
