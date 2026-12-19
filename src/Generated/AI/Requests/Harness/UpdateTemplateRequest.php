<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateTemplateRequest extends Fields
{
    public function __construct(
        public string|Omitted $sourceOciRef = Omitted::Value,
        public string|Omitted $baseTemplate = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'source_oci_ref' => $this->sourceOciRef,
            'base_template' => $this->baseTemplate,
        ];
    }
}
