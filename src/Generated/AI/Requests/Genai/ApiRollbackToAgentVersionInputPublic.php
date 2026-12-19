<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiRollbackToAgentVersionInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $uuid = Omitted::Value,
        public string|Omitted $versionHash = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'uuid' => $this->uuid,
            'version_hash' => $this->versionHash,
        ];
    }
}
