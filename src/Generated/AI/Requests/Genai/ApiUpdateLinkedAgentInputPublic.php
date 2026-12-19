<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateLinkedAgentInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $childAgentUuid = Omitted::Value,
        public string|Omitted $ifCase = Omitted::Value,
        public string|Omitted $parentAgentUuid = Omitted::Value,
        public string|Omitted $routeName = Omitted::Value,
        public string|Omitted $uuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'child_agent_uuid' => $this->childAgentUuid,
            'if_case' => $this->ifCase,
            'parent_agent_uuid' => $this->parentAgentUuid,
            'route_name' => $this->routeName,
            'uuid' => $this->uuid,
        ];
    }
}
