<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class Sso extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public bool|Omitted $required = Omitted::Value,
        public string|Omitted $issuerUrl = Omitted::Value,
        public string|Omitted $clientId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'required' => $this->required,
            'issuer_url' => $this->issuerUrl,
            'client_id' => $this->clientId,
        ];
    }
}
