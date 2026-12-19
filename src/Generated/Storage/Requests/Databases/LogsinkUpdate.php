<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class LogsinkUpdate extends Fields
{
    public function __construct(
        public RsyslogLogsink|ElasticsearchLogsink|OpensearchLogsink|DatadogLogsink $config,
    ) {}

    public function fields(): array
    {
        return [
            'config' => $this->config,
        ];
    }
}
