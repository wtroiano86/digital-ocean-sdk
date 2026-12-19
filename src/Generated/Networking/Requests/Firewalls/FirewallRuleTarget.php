<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Firewalls;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class FirewallRuleTarget extends Fields
{
    /**
     * @param  list<string>|Omitted  $addresses
     * @param  list<int>|Omitted  $dropletIds
     * @param  list<string>|Omitted  $loadBalancerUids
     * @param  list<string>|Omitted  $kubernetesIds
     * @param  list<string>|null|Omitted  $tags
     */
    public function __construct(
        public array|Omitted $addresses = Omitted::Value,
        public array|Omitted $dropletIds = Omitted::Value,
        public array|Omitted $loadBalancerUids = Omitted::Value,
        public array|Omitted $kubernetesIds = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'addresses' => $this->addresses,
            'droplet_ids' => $this->dropletIds,
            'load_balancer_uids' => $this->loadBalancerUids,
            'kubernetes_ids' => $this->kubernetesIds,
            'tags' => $this->tags,
        ];
    }
}
