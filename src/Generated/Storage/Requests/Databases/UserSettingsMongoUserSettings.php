<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UserSettingsMongoUserSettings extends Fields
{
    /**
     * @param  list<string>|Omitted  $databases
     * @param  'readOnly'|'readWrite'|'dbAdmin'|Omitted  $role
     */
    public function __construct(
        public array|Omitted $databases = Omitted::Value,
        public string|Omitted $role = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'databases' => $this->databases,
            'role' => $this->role,
        ];
    }
}
