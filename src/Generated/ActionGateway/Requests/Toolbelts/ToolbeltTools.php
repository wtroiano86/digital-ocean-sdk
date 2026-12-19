<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Toolbelts;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ToolbeltTools extends Fields
{
    /**
     * @param  list<string>  $tools
     */
    public function __construct(
        public array $tools,
    ) {}

    public function fields(): array
    {
        return [
            'tools' => $this->tools,
        ];
    }
}
