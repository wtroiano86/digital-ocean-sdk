<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentInputs extends Fields
{
    public function __construct(
        public string|Omitted $promptKey = Omitted::Value,
        public stdClass|Omitted $defaults = Omitted::Value,
        public stdClass|Omitted $schema = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'prompt_key' => $this->promptKey,
            'defaults' => $this->defaults,
            'schema' => $this->schema,
        ];
    }
}
