<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;

final readonly class MessagesToolUseBlockParam extends Fields
{
    /**
     * @param  'tool_use'  $type
     */
    public function __construct(
        public string $type,
        public string $id,
        public string $name,
        public stdClass $input,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'id' => $this->id,
            'name' => $this->name,
            'input' => $this->input,
        ];
    }
}
