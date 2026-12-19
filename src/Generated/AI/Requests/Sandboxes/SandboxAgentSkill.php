<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentSkill extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedTools
     */
    public function __construct(
        public string $name,
        public string $description,
        public string $instructions,
        public string|Omitted $license = Omitted::Value,
        public stdClass|Omitted $metadata = Omitted::Value,
        public array|Omitted $allowedTools = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'instructions' => $this->instructions,
            'license' => $this->license,
            'metadata' => $this->metadata,
            'allowed_tools' => $this->allowedTools,
        ];
    }
}
