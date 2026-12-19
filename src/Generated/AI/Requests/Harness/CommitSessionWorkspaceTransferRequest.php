<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CommitSessionWorkspaceTransferRequest extends Fields
{
    public function __construct(
        public string|Omitted $sha256 = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'sha256' => $this->sha256,
        ];
    }
}
