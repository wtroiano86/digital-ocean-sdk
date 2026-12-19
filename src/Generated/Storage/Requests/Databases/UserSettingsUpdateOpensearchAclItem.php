<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UserSettingsUpdateOpensearchAclItem extends Fields
{
    /**
     * @param  'deny'|'admin'|'read'|'readwrite'|'write'|Omitted  $permission
     */
    public function __construct(
        public string|Omitted $index = Omitted::Value,
        public string|Omitted $permission = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'index' => $this->index,
            'permission' => $this->permission,
        ];
    }
}
