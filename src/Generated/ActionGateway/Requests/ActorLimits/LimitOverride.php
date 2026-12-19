<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ActorLimits;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class LimitOverride extends Fields
{
    /**
     * @param  'LIMIT_CATEGORY_WEB_SEARCH_REQUESTS_PER_MINUTE'|'LIMIT_CATEGORY_WEB_FETCH_REQUESTS_PER_MINUTE'|'LIMIT_CATEGORY_NATIVE_TOOL_CALLS_REQUESTS_PER_MINUTE'|'LIMIT_CATEGORY_NON_NATIVE_TOOL_CALLS_REQUESTS_PER_MINUTE'|'LIMIT_CATEGORY_BRIGHTDATA_WEB_TOOLS_REQUESTS_PER_MINUTE'  $category
     */
    public function __construct(
        public string $category,
        public string $requestsPerMinute,
    ) {}

    public function fields(): array
    {
        return [
            'category' => $this->category,
            'requests_per_minute' => $this->requestsPerMinute,
        ];
    }
}
