<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayTools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CacheControls extends Fields
{
    /**
     * @param  'auto'|'bypass'|Omitted  $mode
     */
    public function __construct(
        public string|Omitted $mode = Omitted::Value,
        public int|Omitted $maxAgeSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'mode' => $this->mode,
            'max_age_seconds' => $this->maxAgeSeconds,
        ];
    }
}
