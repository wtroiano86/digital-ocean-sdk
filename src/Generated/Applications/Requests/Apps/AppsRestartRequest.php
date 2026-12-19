<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsRestartRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $components
     */
    public function __construct(
        public array|Omitted $components = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'components' => $this->components,
        ];
    }
}
