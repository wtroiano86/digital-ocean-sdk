<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionPoolUpdate extends Fields
{
    public function __construct(
        public string $mode,
        public int $size,
        public string $db,
        public string|Omitted $user = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'mode' => $this->mode,
            'size' => $this->size,
            'db' => $this->db,
            'user' => $this->user,
        ];
    }
}
