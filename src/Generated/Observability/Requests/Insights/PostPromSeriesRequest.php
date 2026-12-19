<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostPromSeriesRequest extends Fields
{
    /**
     * @param  list<string>  $match
     */
    public function __construct(
        public array $match,
        public string|Omitted $start = Omitted::Value,
        public string|Omitted $end = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'match[]' => $this->match,
            'start' => $this->start,
            'end' => $this->end,
        ];
    }
}
