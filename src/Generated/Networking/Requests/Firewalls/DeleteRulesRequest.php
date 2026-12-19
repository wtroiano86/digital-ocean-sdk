<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Firewalls;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DeleteRulesRequest extends Fields
{
    /**
     * @param  list<DeleteRulesRequestInboundRulesItem>|null|Omitted  $inboundRules
     * @param  list<DeleteRulesRequestOutboundRulesItem>|null|Omitted  $outboundRules
     */
    public function __construct(
        public array|null|Omitted $inboundRules = Omitted::Value,
        public array|null|Omitted $outboundRules = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'inbound_rules' => $this->inboundRules,
            'outbound_rules' => $this->outboundRules,
        ];
    }
}
