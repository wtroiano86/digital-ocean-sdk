<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreateCredentialTeamCredential extends Fields
{
    public function __construct(
        public string|Omitted $credentialId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'credential_id' => $this->credentialId,
        ];
    }
}
