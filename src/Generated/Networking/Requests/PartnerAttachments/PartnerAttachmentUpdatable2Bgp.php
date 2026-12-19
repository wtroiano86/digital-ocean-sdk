<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\PartnerAttachments;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PartnerAttachmentUpdatable2Bgp extends Fields
{
    public function __construct(
        public string $localRouterIp,
        public string $peerRouterIp,
        public int $peerRouterAsn,
        public string $authKey,
    ) {}

    public function fields(): array
    {
        return [
            'local_router_ip' => $this->localRouterIp,
            'peer_router_ip' => $this->peerRouterIp,
            'peer_router_asn' => $this->peerRouterAsn,
            'auth_key' => $this->authKey,
        ];
    }
}
