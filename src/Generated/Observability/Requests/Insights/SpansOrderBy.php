<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SpansOrderBy extends Fields
{
    /**
     * @param  'asc'|'desc'|Omitted  $direction
     */
    public function __construct(
        public SpansFilterField $field,
        public string|Omitted $direction = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'field' => $this->field,
            'direction' => $this->direction,
        ];
    }
}
