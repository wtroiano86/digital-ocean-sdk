<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Projects;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ProjectAssignment extends Fields
{
    /**
     * @param  list<string>|Omitted  $resources
     */
    public function __construct(
        public array|Omitted $resources = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'resources' => $this->resources,
        ];
    }
}
