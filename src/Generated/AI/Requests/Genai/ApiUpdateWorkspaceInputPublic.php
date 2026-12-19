<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateWorkspaceInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $workspaceUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'description' => $this->description,
            'name' => $this->name,
            'workspace_uuid' => $this->workspaceUuid,
        ];
    }
}
