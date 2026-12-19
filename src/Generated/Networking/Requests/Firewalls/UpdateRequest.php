<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Firewalls;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateRequest extends Fields
{
    /**
     * @param  list<int>|null|Omitted  $dropletIds
     * @param  list<string>|null|Omitted  $tags
     * @param  list<UpdateRequestInboundRulesItem>|null|Omitted  $inboundRules
     * @param  list<UpdateRequestOutboundRulesItem>|null|Omitted  $outboundRules
     */
    public function __construct(
        public string $name,
        public array|null|Omitted $dropletIds = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
        public array|null|Omitted $inboundRules = Omitted::Value,
        public array|null|Omitted $outboundRules = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'droplet_ids' => $this->dropletIds,
            'tags' => $this->tags,
            'inbound_rules' => $this->inboundRules,
            'outbound_rules' => $this->outboundRules,
        ];
    }
}
