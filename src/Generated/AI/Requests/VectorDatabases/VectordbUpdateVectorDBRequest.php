<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VectorDatabases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VectordbUpdateVectorDBRequest extends Fields
{
    public function __construct(
        public VectordbVectorDBConfig|Omitted $config = Omitted::Value,
        public string|Omitted $id = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'config' => $this->config,
            'id' => $this->id,
            'project_id' => $this->projectId,
        ];
    }
}
