<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Signals;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateTeamConsentRequest extends Fields
{
    public function __construct(
        public bool $enabled,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
        ];
    }
}
