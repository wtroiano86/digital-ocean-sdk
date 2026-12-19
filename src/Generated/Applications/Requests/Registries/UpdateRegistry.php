<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Registries;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateRegistry extends Fields
{
    public function __construct(
        public bool|Omitted $cancel = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cancel' => $this->cancel,
        ];
    }
}
