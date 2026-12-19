<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class RemoveForwardingRulesRequest extends Fields
{
    /**
     * @param  list<ForwardingRule>  $forwardingRules
     */
    public function __construct(
        public array $forwardingRules,
    ) {}

    public function fields(): array
    {
        return [
            'forwarding_rules' => $this->forwardingRules,
        ];
    }
}
