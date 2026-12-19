<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class NfsRequest extends Fields
{
    /**
     * @param  list<string>  $vpcIds
     */
    public function __construct(
        public string $name,
        public int $sizeGib,
        public string $region,
        public array $vpcIds,
        public string|Omitted $performanceTier = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'size_gib' => $this->sizeGib,
            'region' => $this->region,
            'vpc_ids' => $this->vpcIds,
            'performance_tier' => $this->performanceTier,
        ];
    }
}
