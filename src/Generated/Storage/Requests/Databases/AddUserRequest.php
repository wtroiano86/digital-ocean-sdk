<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AddUserRequest extends Fields
{
    public function __construct(
        public string $name,
        public MysqlSettings|Omitted $mysqlSettings = Omitted::Value,
        public UserSettings|Omitted $settings = Omitted::Value,
        public bool|Omitted $readonly = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'mysql_settings' => $this->mysqlSettings,
            'settings' => $this->settings,
            'readonly' => $this->readonly,
        ];
    }
}
