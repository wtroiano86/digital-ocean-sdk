<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UserSettingsUpdateAclItem extends Fields
{
    /**
     * @param  'admin'|'consume'|'produce'|'produceconsume'  $permission
     */
    public function __construct(
        public string $topic,
        public string $permission,
        public string|Omitted $id = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'topic' => $this->topic,
            'permission' => $this->permission,
            'id' => $this->id,
        ];
    }
}
