<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MaintenancePolicy extends Fields
{
    /**
     * @param  'any'|'monday'|'tuesday'|'wednesday'|'thursday'|'friday'|'saturday'|'sunday'|Omitted  $day
     */
    public function __construct(
        public string|Omitted $startTime = Omitted::Value,
        public string|Omitted $day = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'start_time' => $this->startTime,
            'day' => $this->day,
        ];
    }
}
