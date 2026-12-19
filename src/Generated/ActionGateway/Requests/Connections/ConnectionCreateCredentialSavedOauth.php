<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreateCredentialSavedOauth extends Fields
{
    public function __construct(
        public string|Omitted $sourceConnectionId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'source_connection_id' => $this->sourceConnectionId,
        ];
    }
}
