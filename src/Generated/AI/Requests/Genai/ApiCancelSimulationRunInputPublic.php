<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCancelSimulationRunInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $runUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'run_uuid' => $this->runUuid,
        ];
    }
}
