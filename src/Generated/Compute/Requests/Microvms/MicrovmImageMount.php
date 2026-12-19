<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MicrovmImageMount extends Fields
{
    public function __construct(
        public string $ociRef,
        public string $target,
    ) {}

    public function fields(): array
    {
        return [
            'oci_ref' => $this->ociRef,
            'target' => $this->target,
        ];
    }
}
