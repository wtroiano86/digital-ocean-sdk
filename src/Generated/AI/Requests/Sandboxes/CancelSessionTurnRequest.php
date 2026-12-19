<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CancelSessionTurnRequest extends Fields
{
    public function __construct(
        public string|Omitted $runId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'run_id' => $this->runId,
        ];
    }
}
