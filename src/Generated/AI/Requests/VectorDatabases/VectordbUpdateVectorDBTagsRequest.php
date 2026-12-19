<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VectorDatabases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VectordbUpdateVectorDBTagsRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $id = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'id' => $this->id,
            'tags' => $this->tags,
        ];
    }
}
