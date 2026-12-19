<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LbFirewall extends Fields
{
    /**
     * @param  list<string>|Omitted  $deny
     * @param  list<string>|Omitted  $allow
     */
    public function __construct(
        public array|Omitted $deny = Omitted::Value,
        public array|Omitted $allow = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'deny' => $this->deny,
            'allow' => $this->allow,
        ];
    }
}
