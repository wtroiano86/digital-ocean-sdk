<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointPolicy extends Fields
{
    /**
     * @param  'allow'|'ask'|'deny'|'SESSION_POLICY_ACTION_UNSPECIFIED'|Omitted  $defaultAction
     * @param  list<EndpointPolicyRulesItem>|Omitted  $rules
     */
    public function __construct(
        public string|Omitted $defaultAction = Omitted::Value,
        public array|Omitted $rules = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'defaultAction' => $this->defaultAction,
            'rules' => $this->rules,
        ];
    }
}
