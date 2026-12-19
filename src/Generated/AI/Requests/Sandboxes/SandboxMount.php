<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxMount extends Fields
{
    public function __construct(
        public string|Omitted $path = Omitted::Value,
        public string|Omitted $bucket = Omitted::Value,
        public string|Omitted $endpoint = Omitted::Value,
        public string|Omitted $accessKey = Omitted::Value,
        public string|Omitted $secretKey = Omitted::Value,
        public string|Omitted $prefix = Omitted::Value,
        public bool|Omitted $readOnly = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'bucket' => $this->bucket,
            'endpoint' => $this->endpoint,
            'access_key' => $this->accessKey,
            'secret_key' => $this->secretKey,
            'prefix' => $this->prefix,
            'read_only' => $this->readOnly,
        ];
    }
}
