<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VectorDatabases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VectordbCreateVectorDBRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'project_id' => $this->projectId,
            'region' => $this->region,
            'size' => $this->size,
            'tags' => $this->tags,
        ];
    }
}
