<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsCreateDeploymentRequest extends Fields
{
    public function __construct(
        public bool|Omitted $forceBuild = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'force_build' => $this->forceBuild,
        ];
    }
}
