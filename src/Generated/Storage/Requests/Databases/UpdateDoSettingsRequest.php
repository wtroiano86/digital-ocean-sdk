<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateDoSettingsRequest extends Fields
{
    public function __construct(
        public DoSettings $doSettings,
    ) {}

    public function fields(): array
    {
        return [
            'do_settings' => $this->doSettings,
        ];
    }
}
