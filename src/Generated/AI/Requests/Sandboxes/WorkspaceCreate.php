<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class WorkspaceCreate extends Fields
{
    public function __construct(
        public int $sizeLimitGib,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'size_limit_gib' => $this->sizeLimitGib,
            'name' => $this->name,
        ];
    }
}
