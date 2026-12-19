<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class EndpointPromotion extends Fields
{
    public function __construct(
        public string $versionId,
    ) {}

    public function fields(): array
    {
        return [
            'version_id' => $this->versionId,
        ];
    }
}
