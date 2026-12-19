<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppIngressSpecRuleRoutingRedirect extends Fields
{
    public function __construct(
        public string|Omitted $uri = Omitted::Value,
        public string|Omitted $authority = Omitted::Value,
        public int|Omitted $port = Omitted::Value,
        public string|Omitted $scheme = Omitted::Value,
        public int|Omitted $redirectCode = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'uri' => $this->uri,
            'authority' => $this->authority,
            'port' => $this->port,
            'scheme' => $this->scheme,
            'redirect_code' => $this->redirectCode,
        ];
    }
}
