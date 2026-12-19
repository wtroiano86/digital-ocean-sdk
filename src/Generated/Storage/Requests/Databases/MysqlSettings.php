<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class MysqlSettings extends Fields
{
    /**
     * @param  'mysql_native_password'|'caching_sha2_password'  $authPlugin
     */
    public function __construct(
        public string $authPlugin,
    ) {}

    public function fields(): array
    {
        return [
            'auth_plugin' => $this->authPlugin,
        ];
    }
}
