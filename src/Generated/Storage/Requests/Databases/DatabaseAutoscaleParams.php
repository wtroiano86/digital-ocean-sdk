<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabaseAutoscaleParams extends Fields
{
    public function __construct(
        public DatabaseStorageAutoscaleParams|Omitted $storage = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'storage' => $this->storage,
        ];
    }
}
