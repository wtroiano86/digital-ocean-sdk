<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Uptime;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateAlertRequest extends Fields
{
    /**
     * @param  'latency'|'down'|'down_global'|'ssl_expiry'  $type
     * @param  '2m'|'3m'|'5m'|'10m'|'15m'|'30m'|'1h'  $period
     * @param  'greater_than'|'less_than'|Omitted  $comparison
     */
    public function __construct(
        public string $name,
        public string $type,
        public Notification $notifications,
        public string $period,
        public int|Omitted $threshold = Omitted::Value,
        public string|Omitted $comparison = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'notifications' => $this->notifications,
            'period' => $this->period,
            'threshold' => $this->threshold,
            'comparison' => $this->comparison,
        ];
    }
}
