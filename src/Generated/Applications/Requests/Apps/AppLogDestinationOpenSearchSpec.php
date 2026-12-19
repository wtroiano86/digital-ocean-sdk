<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppLogDestinationOpenSearchSpec extends Fields
{
    public function __construct(
        public string|Omitted $endpoint = Omitted::Value,
        public AppLogDestinationOpenSearchSpecBasicAuth|Omitted $basicAuth = Omitted::Value,
        public string|Omitted $indexName = Omitted::Value,
        public string|Omitted $clusterName = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'endpoint' => $this->endpoint,
            'basic_auth' => $this->basicAuth,
            'index_name' => $this->indexName,
            'cluster_name' => $this->clusterName,
        ];
    }
}
