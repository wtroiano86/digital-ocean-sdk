<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class OpensearchConfigRequest extends Fields
{
    public function __construct(
        public string $endpoint,
        public OpensearchConfigRequestCredentials|Omitted $credentials = Omitted::Value,
        public string|Omitted $clusterUuid = Omitted::Value,
        public string|Omitted $clusterName = Omitted::Value,
        public string|Omitted $indexName = Omitted::Value,
        public int|Omitted $retentionDays = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'endpoint' => $this->endpoint,
            'credentials' => $this->credentials,
            'cluster_uuid' => $this->clusterUuid,
            'cluster_name' => $this->clusterName,
            'index_name' => $this->indexName,
            'retention_days' => $this->retentionDays,
        ];
    }
}
