<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostPromLabelsRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $match
     */
    public function __construct(
        public string|Omitted $start = Omitted::Value,
        public string|Omitted $end = Omitted::Value,
        public array|Omitted $match = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'start' => $this->start,
            'end' => $this->end,
            'match[]' => $this->match,
        ];
    }
}
