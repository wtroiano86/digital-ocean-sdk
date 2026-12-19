<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class FirewallRule extends Fields
{
    /**
     * @param  'droplet'|'k8s'|'ip_addr'|'tag'|'app'  $type
     */
    public function __construct(
        public string $type,
        public string $value,
        public string|Omitted $uuid = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'value' => $this->value,
            'uuid' => $this->uuid,
            'description' => $this->description,
        ];
    }
}
