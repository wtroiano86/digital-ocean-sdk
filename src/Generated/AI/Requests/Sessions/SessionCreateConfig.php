<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sessions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SessionCreateConfig extends Fields
{
    public function __construct(
        public SessionCache|Omitted $cache = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cache' => $this->cache,
        ];
    }
}
