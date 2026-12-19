<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MessagesRequestTextBlockParam extends Fields
{
    /**
     * @param  'text'  $type
     */
    public function __construct(
        public string $type,
        public string $text,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'text' => $this->text,
        ];
    }
}
