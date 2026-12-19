<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Tags;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class TagsResource extends Fields
{
    /**
     * @param  list<TagsResourceResourcesItem>  $resources
     */
    public function __construct(
        public array $resources,
    ) {}

    public function fields(): array
    {
        return [
            'resources' => $this->resources,
        ];
    }
}
