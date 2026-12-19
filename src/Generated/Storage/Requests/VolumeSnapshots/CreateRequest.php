<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VolumeSnapshots;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateRequest extends Fields
{
    /**
     * @param  list<string>|null|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public array|null|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'tags' => $this->tags,
        ];
    }
}
