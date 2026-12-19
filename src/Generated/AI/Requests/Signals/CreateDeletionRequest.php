<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Signals;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateDeletionRequest extends Fields
{
    /**
     * @param  'agent'|'inference'  $type
     */
    public function __construct(
        public string $type,
        public int $teamId,
        public string|Omitted $environmentId = Omitted::Value,
        public string|Omitted $agentId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'team_id' => $this->teamId,
            'environment_id' => $this->environmentId,
            'agent_id' => $this->agentId,
        ];
    }
}
