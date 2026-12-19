<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ForwardingRule extends Fields
{
    /**
     * @param  'http'|'https'|'http2'|'http3'|'tcp'|'udp'  $entryProtocol
     * @param  'http'|'https'|'http2'|'tcp'|'udp'  $targetProtocol
     */
    public function __construct(
        public string $entryProtocol,
        public int $entryPort,
        public string $targetProtocol,
        public int $targetPort,
        public string|Omitted $certificateId = Omitted::Value,
        public bool|Omitted $tlsPassthrough = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'entry_protocol' => $this->entryProtocol,
            'entry_port' => $this->entryPort,
            'target_protocol' => $this->targetProtocol,
            'target_port' => $this->targetPort,
            'certificate_id' => $this->certificateId,
            'tls_passthrough' => $this->tlsPassthrough,
        ];
    }
}
