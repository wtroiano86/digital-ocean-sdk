<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DropletActions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DropletBackupPolicy extends Fields
{
    /**
     * @param  'daily'|'weekly'|Omitted  $plan
     * @param  'SUN'|'MON'|'TUE'|'WED'|'THU'|'FRI'|'SAT'|Omitted  $weekday
     */
    public function __construct(
        public string|Omitted $plan = Omitted::Value,
        public string|Omitted $weekday = Omitted::Value,
        public int|Omitted $hour = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'plan' => $this->plan,
            'weekday' => $this->weekday,
            'hour' => $this->hour,
        ];
    }
}
