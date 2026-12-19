<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmEgressPolicyRulesItem extends Fields
{
    public function __construct(
        public string|Omitted $domain = Omitted::Value,
        public string|Omitted $ip = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'domain' => $this->domain,
            'ip' => $this->ip,
        ];
    }
}
