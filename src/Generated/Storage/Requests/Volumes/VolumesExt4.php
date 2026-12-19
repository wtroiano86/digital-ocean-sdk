<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Volumes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VolumesExt4 extends Fields
{
    /**
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'  $region
     * @param  list<string>|null|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public int $sizeGigabytes,
        public string $region,
        public string|Omitted $description = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
        public string|Omitted $snapshotId = Omitted::Value,
        public string|Omitted $filesystemType = Omitted::Value,
        public string|Omitted $filesystemLabel = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'size_gigabytes' => $this->sizeGigabytes,
            'region' => $this->region,
            'description' => $this->description,
            'tags' => $this->tags,
            'snapshot_id' => $this->snapshotId,
            'filesystem_type' => $this->filesystemType,
            'filesystem_label' => $this->filesystemLabel,
        ];
    }
}
