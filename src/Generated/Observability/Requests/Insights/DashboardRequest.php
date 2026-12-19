<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DashboardRequest extends Fields
{
    public function __construct(
        public string $spec,
    ) {}

    public function fields(): array
    {
        return [
            'spec' => $this->spec,
        ];
    }
}
