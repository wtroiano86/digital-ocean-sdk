<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class StickySessions extends Fields
{
    /**
     * @param  'cookies'|'none'|Omitted  $type
     */
    public function __construct(
        public string|Omitted $type = Omitted::Value,
        public string|Omitted $cookieName = Omitted::Value,
        public int|Omitted $cookieTtlSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'cookie_name' => $this->cookieName,
            'cookie_ttl_seconds' => $this->cookieTtlSeconds,
        ];
    }
}
