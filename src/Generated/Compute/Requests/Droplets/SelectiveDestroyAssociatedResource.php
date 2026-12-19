<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Droplets;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SelectiveDestroyAssociatedResource extends Fields
{
    /**
     * @param  list<string>|Omitted  $floatingIps
     * @param  list<string>|Omitted  $reservedIps
     * @param  list<string>|Omitted  $snapshots
     * @param  list<string>|Omitted  $volumes
     * @param  list<string>|Omitted  $volumeSnapshots
     */
    public function __construct(
        public array|Omitted $floatingIps = Omitted::Value,
        public array|Omitted $reservedIps = Omitted::Value,
        public array|Omitted $snapshots = Omitted::Value,
        public array|Omitted $volumes = Omitted::Value,
        public array|Omitted $volumeSnapshots = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'floating_ips' => $this->floatingIps,
            'reserved_ips' => $this->reservedIps,
            'snapshots' => $this->snapshots,
            'volumes' => $this->volumes,
            'volume_snapshots' => $this->volumeSnapshots,
        ];
    }
}
