<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateLogsinkRequest extends Fields
{
    /**
     * @param  'rsyslog'|'elasticsearch'|'opensearch'|'datadog'  $sinkType
     */
    public function __construct(
        public string $sinkName,
        public string $sinkType,
        public RsyslogLogsink|ElasticsearchLogsink|OpensearchLogsink|DatadogLogsink $config,
    ) {}

    public function fields(): array
    {
        return [
            'sink_name' => $this->sinkName,
            'sink_type' => $this->sinkType,
            'config' => $this->config,
        ];
    }
}
