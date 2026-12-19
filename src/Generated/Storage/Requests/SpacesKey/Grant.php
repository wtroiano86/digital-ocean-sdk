<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\SpacesKey;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class Grant extends Fields
{
    public function __construct(
        public string $bucket,
        public string $permission,
    ) {}

    public function fields(): array
    {
        return [
            'bucket' => $this->bucket,
            'permission' => $this->permission,
        ];
    }
}
