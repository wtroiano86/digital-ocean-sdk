<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabaseClusterResize extends Fields
{
    public function __construct(
        public string $size,
        public int $numNodes,
        public int|Omitted $storageSizeMib = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'size' => $this->size,
            'num_nodes' => $this->numNodes,
            'storage_size_mib' => $this->storageSizeMib,
        ];
    }
}
