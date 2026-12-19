<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateResponseRequestToolsItem extends Fields
{
    /**
     * @param  'function'  $type
     */
    public function __construct(
        public string $type,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public stdClass|Omitted $parameters = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'name' => $this->name,
            'description' => $this->description,
            'parameters' => $this->parameters,
        ];
    }
}
