<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Cdn;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CdnEndpoint extends Fields
{
    public function __construct(
        public string $origin,
        public int|Omitted $ttl = Omitted::Value,
        public string|Omitted $certificateId = Omitted::Value,
        public string|Omitted $customDomain = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'origin' => $this->origin,
            'ttl' => $this->ttl,
            'certificate_id' => $this->certificateId,
            'custom_domain' => $this->customDomain,
        ];
    }
}
