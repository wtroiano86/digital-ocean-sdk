<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TracesSearchRequest extends Fields
{
    /**
     * @param  list<TracesOrderBy>|Omitted  $orderBy
     */
    public function __construct(
        public TracesTimeRange $timeRange,
        public TracesFilterExpression|Omitted $filter = Omitted::Value,
        public array|Omitted $orderBy = Omitted::Value,
        public TracesPaginationRequest|Omitted $pagination = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'time_range' => $this->timeRange,
            'filter' => $this->filter,
            'order_by' => $this->orderBy,
            'pagination' => $this->pagination,
        ];
    }
}
