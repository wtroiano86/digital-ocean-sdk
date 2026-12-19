<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpgradeClusterRequest extends Fields
{
    public function __construct(
        public string|Omitted $version = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'version' => $this->version,
        ];
    }
}
