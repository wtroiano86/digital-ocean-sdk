<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiChunkingOptions extends Fields
{
    public function __construct(
        public int|Omitted $childChunkSize = Omitted::Value,
        public int|Omitted $maxChunkSize = Omitted::Value,
        public int|Omitted $parentChunkSize = Omitted::Value,
        public float|Omitted $semanticThreshold = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'child_chunk_size' => $this->childChunkSize,
            'max_chunk_size' => $this->maxChunkSize,
            'parent_chunk_size' => $this->parentChunkSize,
            'semantic_threshold' => $this->semanticThreshold,
        ];
    }
}
