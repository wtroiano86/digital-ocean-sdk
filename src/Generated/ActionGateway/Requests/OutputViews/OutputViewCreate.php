<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\OutputViews;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class OutputViewCreate extends Fields
{
    /**
     * @param  list<string>  $fields
     */
    public function __construct(
        public string $name,
        public array $fields,
        public string|Omitted $tool = Omitted::Value,
        public string|Omitted $toolId = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'fields' => $this->fields,
            'tool' => $this->tool,
            'tool_id' => $this->toolId,
            'description' => $this->description,
        ];
    }
}
