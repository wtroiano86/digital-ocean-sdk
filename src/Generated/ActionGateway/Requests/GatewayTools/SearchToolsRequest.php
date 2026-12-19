<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayTools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SearchToolsRequest extends Fields
{
    /**
     * @param  list<SearchQuery>  $queries
     * @param  list<string>|Omitted  $providers
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public array $queries,
        public array|Omitted $providers = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public int|Omitted $limit = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'queries' => $this->queries,
            'providers' => $this->providers,
            'tags' => $this->tags,
            'limit' => $this->limit,
        ];
    }
}
