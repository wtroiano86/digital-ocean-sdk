<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppMetricsBandwidthUsageRequest extends Fields
{
    /**
     * @param  list<string>  $appIds
     */
    public function __construct(
        public array $appIds,
        public string|Omitted $date = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'app_ids' => $this->appIds,
            'date' => $this->date,
        ];
    }
}
