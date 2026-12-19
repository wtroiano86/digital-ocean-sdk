<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SandboxRollback extends Fields
{
    public function __construct(
        public string $snapshotId,
    ) {}

    public function fields(): array
    {
        return [
            'snapshot_id' => $this->snapshotId,
        ];
    }
}
