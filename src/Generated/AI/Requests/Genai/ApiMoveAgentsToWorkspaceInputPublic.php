<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiMoveAgentsToWorkspaceInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $agentUuids
     */
    public function __construct(
        public array|Omitted $agentUuids = Omitted::Value,
        public string|Omitted $workspaceUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_uuids' => $this->agentUuids,
            'workspace_uuid' => $this->workspaceUuid,
        ];
    }
}
