<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\OutputViews;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class OutputViewPreview extends Fields
{
    /**
     * @param  list<string>  $fields
     */
    public function __construct(
        public array $fields,
        public string|Omitted $tool = Omitted::Value,
        public string|Omitted $toolId = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'fields' => $this->fields,
            'tool' => $this->tool,
            'tool_id' => $this->toolId,
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}
