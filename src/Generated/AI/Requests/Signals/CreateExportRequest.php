<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Signals;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateExportRequest extends Fields
{
    /**
     * @param  'agent'|'inference'|Omitted  $type
     * @param  list<string>|Omitted  $signalType
     * @param  list<string>|Omitted  $sessionIds
     */
    public function __construct(
        public string|Omitted $type = Omitted::Value,
        public string|Omitted $environmentId = Omitted::Value,
        public string|Omitted $agentId = Omitted::Value,
        public array|Omitted $signalType = Omitted::Value,
        public array|Omitted $sessionIds = Omitted::Value,
        public string|Omitted $startTime = Omitted::Value,
        public string|Omitted $endTime = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'environment_id' => $this->environmentId,
            'agent_id' => $this->agentId,
            'signal_type' => $this->signalType,
            'session_ids' => $this->sessionIds,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
        ];
    }
}
