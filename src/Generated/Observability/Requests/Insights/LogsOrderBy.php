<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogsOrderBy extends Fields
{
    /**
     * @param  'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|Omitted  $direction
     */
    public function __construct(
        public LogsFieldRef $field,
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
