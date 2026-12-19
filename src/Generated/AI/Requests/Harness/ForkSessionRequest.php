<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ForkSessionRequest extends Fields
{
    public function __construct(
        public string|Omitted $fromCheckpointId = Omitted::Value,
        public int|Omitted $count = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'from_checkpoint_id' => $this->fromCheckpointId,
            'count' => $this->count,
        ];
    }
}
