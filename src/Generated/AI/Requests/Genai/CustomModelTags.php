<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CustomModelTags extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public array|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tags' => $this->tags,
        ];
    }
}
