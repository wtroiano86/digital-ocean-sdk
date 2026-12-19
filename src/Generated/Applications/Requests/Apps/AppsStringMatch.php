<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsStringMatch extends Fields
{
    public function __construct(
        public string|null|Omitted $exact = Omitted::Value,
        public string|null|Omitted $prefix = Omitted::Value,
        public string|Omitted $regex = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'exact' => $this->exact,
            'prefix' => $this->prefix,
            'regex' => $this->regex,
        ];
    }
}
