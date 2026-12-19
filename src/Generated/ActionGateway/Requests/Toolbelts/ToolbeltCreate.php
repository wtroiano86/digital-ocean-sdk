<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Toolbelts;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ToolbeltCreate extends Fields
{
    /**
     * @param  list<string>|Omitted  $tools
     */
    public function __construct(
        public string $name,
        public string|Omitted $version = Omitted::Value,
        public string|Omitted $displayName = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'version' => $this->version,
            'display_name' => $this->displayName,
            'description' => $this->description,
            'tools' => $this->tools,
        ];
    }
}
