<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TemplateUpdate extends Fields
{
    public function __construct(
        public string|Omitted $baseTemplate = Omitted::Value,
        public string|Omitted $sourceOciRef = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'base_template' => $this->baseTemplate,
            'source_oci_ref' => $this->sourceOciRef,
        ];
    }
}
