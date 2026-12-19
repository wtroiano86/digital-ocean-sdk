<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MessagesApiMessageParam extends Fields
{
    /**
     * @param  'user'|'assistant'  $role
     * @param  string|list<MessagesRequestTextBlockParam|MessagesImageBlockParam|MessagesToolUseBlockParam|MessagesToolResultBlockParam>  $content
     */
    public function __construct(
        public string $role,
        public string|array $content,
    ) {}

    public function fields(): array
    {
        return [
            'role' => $this->role,
            'content' => $this->content,
        ];
    }
}
