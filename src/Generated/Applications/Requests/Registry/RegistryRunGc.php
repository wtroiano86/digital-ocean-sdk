<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Registry;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RegistryRunGc extends Fields
{
    /**
     * @param  'untagged manifests only'|'unreferenced blobs only'|'untagged manifests and unreferenced blobs'|Omitted  $type
     */
    public function __construct(
        public string|Omitted $type = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
        ];
    }
}
