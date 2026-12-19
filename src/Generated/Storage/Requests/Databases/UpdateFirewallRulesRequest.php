<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateFirewallRulesRequest extends Fields
{
    /**
     * @param  list<FirewallRule>|Omitted  $rules
     */
    public function __construct(
        public array|Omitted $rules = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'rules' => $this->rules,
        ];
    }
}
