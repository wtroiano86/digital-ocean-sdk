<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppIngressSpecRuleRoutingComponent extends Fields
{
    public function __construct(
        public string $name,
        public string|Omitted $preservePathPrefix = Omitted::Value,
        public string|Omitted $rewrite = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'preserve_path_prefix' => $this->preservePathPrefix,
            'rewrite' => $this->rewrite,
        ];
    }
}
