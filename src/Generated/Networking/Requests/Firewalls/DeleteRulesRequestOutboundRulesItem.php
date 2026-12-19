<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Firewalls;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DeleteRulesRequestOutboundRulesItem extends Fields
{
    /**
     * @param  'tcp'|'udp'|'icmp'  $protocol
     * @param  'allow'|'deny'|Omitted  $action
     */
    public function __construct(
        public string $protocol,
        public string $ports,
        public FirewallRuleTarget $destinations,
        public string|Omitted $action = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'protocol' => $this->protocol,
            'ports' => $this->ports,
            'destinations' => $this->destinations,
            'action' => $this->action,
        ];
    }
}
