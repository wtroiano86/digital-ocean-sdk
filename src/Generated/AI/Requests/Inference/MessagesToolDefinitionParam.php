<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MessagesToolDefinitionParam extends Fields
{
    public function __construct(
        public string $name,
        public stdClass $inputSchema,
        public string|Omitted $description = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'input_schema' => $this->inputSchema,
            'description' => $this->description,
        ];
    }
}
