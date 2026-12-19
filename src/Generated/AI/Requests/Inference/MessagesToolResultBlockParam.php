<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;

final readonly class MessagesToolResultBlockParam extends Fields
{
    /**
     * @param  'tool_result'  $type
     * @param  string|list<stdClass>  $content
     */
    public function __construct(
        public string $type,
        public string $toolUseId,
        public string|array $content,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'tool_use_id' => $this->toolUseId,
            'content' => $this->content,
        ];
    }
}
