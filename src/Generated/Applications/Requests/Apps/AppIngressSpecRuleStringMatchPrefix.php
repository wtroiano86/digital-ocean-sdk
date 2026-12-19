<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AppIngressSpecRuleStringMatchPrefix extends Fields
{
    public function __construct(
        public ?string $prefix,
    ) {}

    public function fields(): array
    {
        return [
            'prefix' => $this->prefix,
        ];
    }
}
