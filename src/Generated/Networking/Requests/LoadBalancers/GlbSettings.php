<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class GlbSettings extends Fields
{
    /**
     * @param  'http'|'https'|'http2'|Omitted  $targetProtocol
     */
    public function __construct(
        public string|Omitted $targetProtocol = Omitted::Value,
        public int|Omitted $targetPort = Omitted::Value,
        public GlbSettingsCdn|Omitted $cdn = Omitted::Value,
        public stdClass|Omitted $regionPriorities = Omitted::Value,
        public int|Omitted $failoverThreshold = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'target_protocol' => $this->targetProtocol,
            'target_port' => $this->targetPort,
            'cdn' => $this->cdn,
            'region_priorities' => $this->regionPriorities,
            'failover_threshold' => $this->failoverThreshold,
        ];
    }
}
