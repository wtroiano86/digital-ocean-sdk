<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TracesPaginationRequest extends Fields
{
    public function __construct(
        public int|Omitted $limit = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'limit' => $this->limit,
        ];
    }
}
