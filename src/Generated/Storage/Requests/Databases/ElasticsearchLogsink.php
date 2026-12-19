<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ElasticsearchLogsink extends Fields
{
    public function __construct(
        public string $url,
        public string $indexPrefix,
        public int|Omitted $indexDaysMax = Omitted::Value,
        public float|Omitted $timeout = Omitted::Value,
        public string|Omitted $ca = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'url' => $this->url,
            'index_prefix' => $this->indexPrefix,
            'index_days_max' => $this->indexDaysMax,
            'timeout' => $this->timeout,
            'ca' => $this->ca,
        ];
    }
}
