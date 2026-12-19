<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SnapshotCreate extends Fields
{
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $ttl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'ttl' => $this->ttl,
        ];
    }
}
