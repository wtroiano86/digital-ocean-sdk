<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateUserRequest extends Fields
{
    public function __construct(
        public UserSettingsUpdate $settings,
    ) {}

    public function fields(): array
    {
        return [
            'settings' => $this->settings,
        ];
    }
}
