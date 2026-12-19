<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewayTools;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SearchQuery extends Fields
{
    public function __construct(
        public string $useCase,
        public string|Omitted $knownFields = Omitted::Value,
        public string|Omitted $connectionId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'use_case' => $this->useCase,
            'known_fields' => $this->knownFields,
            'connection_id' => $this->connectionId,
        ];
    }
}
