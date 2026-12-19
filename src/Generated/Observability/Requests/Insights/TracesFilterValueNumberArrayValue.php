<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class TracesFilterValueNumberArrayValue extends Fields
{
    /**
     * @param  list<float>  $values
     */
    public function __construct(
        public array $values,
    ) {}

    public function fields(): array
    {
        return [
            'values' => $this->values,
        ];
    }
}
