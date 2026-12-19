<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RsyslogLogsink extends Fields
{
    /**
     * @param  'rfc5424'|'rfc3164'|'custom'  $format
     */
    public function __construct(
        public string $server,
        public int $port,
        public bool $tls,
        public string $format,
        public string|Omitted $logline = Omitted::Value,
        public string|Omitted $sd = Omitted::Value,
        public string|Omitted $ca = Omitted::Value,
        public string|Omitted $key = Omitted::Value,
        public string|Omitted $cert = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'server' => $this->server,
            'port' => $this->port,
            'tls' => $this->tls,
            'format' => $this->format,
            'logline' => $this->logline,
            'sd' => $this->sd,
            'ca' => $this->ca,
            'key' => $this->key,
            'cert' => $this->cert,
        ];
    }
}
