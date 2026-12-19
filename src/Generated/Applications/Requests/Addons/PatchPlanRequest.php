<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Addons;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PatchPlanRequest extends Fields
{
    public function __construct(
        public string $planSlug,
    ) {}

    public function fields(): array
    {
        return [
            'plan_slug' => $this->planSlug,
        ];
    }
}
