<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ClusterRegistries extends Fields
{
    /**
     * @param  list<string>|Omitted  $clusterUuids
     * @param  list<string>|Omitted  $registries
     */
    public function __construct(
        public array|Omitted $clusterUuids = Omitted::Value,
        public array|Omitted $registries = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cluster_uuids' => $this->clusterUuids,
            'registries' => $this->registries,
        ];
    }
}
