<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppIngressSpecRuleMatch extends Fields
{
    public function __construct(
        public AppIngressSpecRuleStringMatchPrefix|Omitted $path = Omitted::Value,
        public AppIngressSpecRuleStringMatchExact|Omitted $authority = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'authority' => $this->authority,
        ];
    }
}
