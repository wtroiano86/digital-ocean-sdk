<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateAgentDeploymentVisibilityInputPublic extends Fields
{
    /**
     * @param  'VISIBILITY_UNKNOWN'|'VISIBILITY_DISABLED'|'VISIBILITY_PLAYGROUND'|'VISIBILITY_PUBLIC'|'VISIBILITY_PRIVATE'|Omitted  $visibility
     */
    public function __construct(
        public string|Omitted $uuid = Omitted::Value,
        public string|Omitted $visibility = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'uuid' => $this->uuid,
            'visibility' => $this->visibility,
        ];
    }
}
