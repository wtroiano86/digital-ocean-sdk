<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DropletActions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DropletActionResize extends Fields
{
    /**
     * @param  'enable_backups'|'disable_backups'|'reboot'|'power_cycle'|'shutdown'|'power_off'|'power_on'|'restore'|'password_reset'|'resize'|'rebuild'|'rename'|'change_kernel'|'enable_ipv6'|'snapshot'  $type
     */
    public function __construct(
        public string $type,
        public bool|Omitted $disk = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'disk' => $this->disk,
            'size' => $this->size,
        ];
    }
}
