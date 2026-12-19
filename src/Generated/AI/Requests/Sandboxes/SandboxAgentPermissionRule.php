<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentPermissionRule extends Fields
{
    public function __construct(
        public string $tool,
        public string $action,
        public stdClass|Omitted $match = Omitted::Value,
        public string|Omitted $enforcement = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tool' => $this->tool,
            'action' => $this->action,
            'match' => $this->match,
            'enforcement' => $this->enforcement,
        ];
    }
}
