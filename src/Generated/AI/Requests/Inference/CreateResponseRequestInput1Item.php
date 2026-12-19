<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateResponseRequestInput1Item extends Fields
{
    /**
     * @param  'user'|'assistant'|'system'|'tool'|'developer'|Omitted  $role
     */
    public function __construct(
        public string $content,
        public string|Omitted $role = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'content' => $this->content,
            'role' => $this->role,
        ];
    }
}
