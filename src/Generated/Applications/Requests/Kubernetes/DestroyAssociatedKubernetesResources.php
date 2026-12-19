<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DestroyAssociatedKubernetesResources extends Fields
{
    /**
     * @param  list<string>|Omitted  $loadBalancers
     * @param  list<string>|Omitted  $volumes
     * @param  list<string>|Omitted  $volumeSnapshots
     */
    public function __construct(
        public array|Omitted $loadBalancers = Omitted::Value,
        public array|Omitted $volumes = Omitted::Value,
        public array|Omitted $volumeSnapshots = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'load_balancers' => $this->loadBalancers,
            'volumes' => $this->volumes,
            'volume_snapshots' => $this->volumeSnapshots,
        ];
    }
}
