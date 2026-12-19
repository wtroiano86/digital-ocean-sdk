<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class FileMove extends Fields
{
    public function __construct(
        public string $source,
        public string $destination,
    ) {}

    public function fields(): array
    {
        return [
            'source' => $this->source,
            'destination' => $this->destination,
        ];
    }
}
