<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class TemplateCreate extends Fields
{
    public function __construct(
        public string $name,
        public string $baseTemplate,
        public string $sourceOciRef,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'base_template' => $this->baseTemplate,
            'source_oci_ref' => $this->sourceOciRef,
        ];
    }
}
