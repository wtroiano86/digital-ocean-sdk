<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AcceleratorConfigSpec extends Fields
{
    public function __construct(
        public int $scale,
        public string $type,
        public string $acceleratorSlug,
    ) {}

    public function fields(): array
    {
        return [
            'scale' => $this->scale,
            'type' => $this->type,
            'accelerator_slug' => $this->acceleratorSlug,
        ];
    }
}
