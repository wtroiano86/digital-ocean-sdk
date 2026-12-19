<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostPromQueryRangeRequest extends Fields
{
    public function __construct(
        public string $query,
        public string $start,
        public string $end,
        public string $step,
        public string|Omitted $timeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'query' => $this->query,
            'start' => $this->start,
            'end' => $this->end,
            'step' => $this->step,
            'timeout' => $this->timeout,
        ];
    }
}
