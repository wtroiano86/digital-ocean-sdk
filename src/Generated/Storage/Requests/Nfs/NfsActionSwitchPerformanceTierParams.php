<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class NfsActionSwitchPerformanceTierParams extends Fields
{
    public function __construct(
        public string $performanceTier,
    ) {}

    public function fields(): array
    {
        return [
            'performance_tier' => $this->performanceTier,
        ];
    }
}
