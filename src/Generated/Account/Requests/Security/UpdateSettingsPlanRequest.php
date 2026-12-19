<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Security;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateSettingsPlanRequest extends Fields
{
    public function __construct(
        public stdClass|Omitted $tierCoverage = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tier_coverage' => $this->tierCoverage,
        ];
    }
}
