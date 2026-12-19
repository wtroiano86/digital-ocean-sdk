<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostPromQueryRequest extends Fields
{
    public function __construct(
        public string $query,
        public string|Omitted $time = Omitted::Value,
        public string|Omitted $timeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'query' => $this->query,
            'time' => $this->time,
            'timeout' => $this->timeout,
        ];
    }
}
