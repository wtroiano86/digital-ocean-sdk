<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiMcpServer extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedTools
     */
    public function __construct(
        public array|Omitted $allowedTools = Omitted::Value,
        public string|Omitted $authorization = Omitted::Value,
        public stdClass|Omitted $headers = Omitted::Value,
        public string|Omitted $serverLabel = Omitted::Value,
        public string|Omitted $serverUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'allowed_tools' => $this->allowedTools,
            'authorization' => $this->authorization,
            'headers' => $this->headers,
            'server_label' => $this->serverLabel,
            'server_url' => $this->serverUrl,
        ];
    }
}
