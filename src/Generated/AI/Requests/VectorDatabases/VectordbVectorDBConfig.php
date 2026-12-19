<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VectorDatabases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VectordbVectorDBConfig extends Fields
{
    public function __construct(
        public string|Omitted $defaultQuantization = Omitted::Value,
        public bool|Omitted $enableAutoSchema = Omitted::Value,
        public string|Omitted $weaviateVersion = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'default_quantization' => $this->defaultQuantization,
            'enable_auto_schema' => $this->enableAutoSchema,
            'weaviate_version' => $this->weaviateVersion,
        ];
    }
}
