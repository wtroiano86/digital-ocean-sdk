<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogsPaginationRequest extends Fields
{
    public function __construct(
        public int|Omitted $limit = Omitted::Value,
        public string|Omitted $cursor = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'limit' => $this->limit,
            'cursor' => $this->cursor,
        ];
    }
}
