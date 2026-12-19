<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmEgressPolicy extends Fields
{
    /**
     * @param  'deny'|'allow'|Omitted  $defaultAction
     * @param  list<MicrovmEgressPolicyRulesItem>|Omitted  $rules
     * @param  list<MicrovmEgressPolicyCredentialsItem>|Omitted  $credentials
     */
    public function __construct(
        public string|Omitted $defaultAction = Omitted::Value,
        public array|Omitted $rules = Omitted::Value,
        public array|Omitted $credentials = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'default_action' => $this->defaultAction,
            'rules' => $this->rules,
            'credentials' => $this->credentials,
        ];
    }
}
