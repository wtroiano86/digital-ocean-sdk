<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CancelSessionWorkspaceTransferRequest extends Fields
{
    public function __construct(
        public string|Omitted $reason = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'reason' => $this->reason,
        ];
    }
}
