<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Firewalls;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DeleteTagsRequest extends Fields
{
    /**
     * @param  list<string>|null  $tags
     */
    public function __construct(
        public ?array $tags,
    ) {}

    public function fields(): array
    {
        return [
            'tags' => $this->tags,
        ];
    }
}
