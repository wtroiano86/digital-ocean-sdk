<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\PartnerAttachments;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PartnerAttachmentWritable extends Fields
{
    /**
     * @param  'nyc'|'sfo'|'fra'|'ams'|'sgp'  $region
     * @param  list<string>  $vpcIds
     * @param  'MEGAPORT_BLUE'|'MEGAPORT_RED'|Omitted  $redundancyZone
     */
    public function __construct(
        public string $name,
        public int $connectionBandwidthInMbps,
        public string $region,
        public string $naasProvider,
        public array $vpcIds,
        public string|Omitted $parentUuid = Omitted::Value,
        public PartnerAttachmentWritableBgp|Omitted $bgp = Omitted::Value,
        public string|Omitted $redundancyZone = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'connection_bandwidth_in_mbps' => $this->connectionBandwidthInMbps,
            'region' => $this->region,
            'naas_provider' => $this->naasProvider,
            'vpc_ids' => $this->vpcIds,
            'parent_uuid' => $this->parentUuid,
            'bgp' => $this->bgp,
            'redundancy_zone' => $this->redundancyZone,
        ];
    }
}
