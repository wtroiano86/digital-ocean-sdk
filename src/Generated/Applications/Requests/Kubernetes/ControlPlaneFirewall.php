<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ControlPlaneFirewall extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedAddresses
     */
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public array|Omitted $allowedAddresses = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'allowed_addresses' => $this->allowedAddresses,
        ];
    }
}
