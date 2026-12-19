<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MetricsQuery extends Fields
{
    /**
     * @param  list<QueryFilter>|Omitted  $filters
     * @param  list<string>|Omitted  $resourceUrns
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string $metric,
        public array|Omitted $filters = Omitted::Value,
        public array|Omitted $resourceUrns = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'metric' => $this->metric,
            'filters' => $this->filters,
            'resource_urns' => $this->resourceUrns,
            'tags' => $this->tags,
        ];
    }
}
