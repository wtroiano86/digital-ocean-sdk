<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentPermissions extends Fields
{
    /**
     * @param  list<SandboxAgentPermissionRule>|Omitted  $rules
     */
    public function __construct(
        public string|Omitted $default = Omitted::Value,
        public array|Omitted $rules = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'default' => $this->default,
            'rules' => $this->rules,
        ];
    }
}
