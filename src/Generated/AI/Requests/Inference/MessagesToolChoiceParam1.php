<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MessagesToolChoiceParam1 extends Fields
{
    /**
     * @param  'auto'|'any'|'tool'  $type
     */
    public function __construct(
        public string $type,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'name' => $this->name,
        ];
    }
}
