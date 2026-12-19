<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SendInputRequest extends Fields
{
    public function __construct(
        public string $text,
    ) {}

    public function fields(): array
    {
        return [
            'text' => $this->text,
        ];
    }
}
