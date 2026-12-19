<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MessagesImageSourceParam extends Fields
{
    public function __construct(
        public string $type,
        public string $mediaType,
        public string $data,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'media_type' => $this->mediaType,
            'data' => $this->data,
        ];
    }
}
