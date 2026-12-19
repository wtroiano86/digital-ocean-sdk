<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TracesFilterValue extends Fields
{
    public function __construct(
        public string|Omitted $stringValue = Omitted::Value,
        public float|Omitted $numberValue = Omitted::Value,
        public TracesFilterValueStringArrayValue|Omitted $stringArrayValue = Omitted::Value,
        public TracesFilterValueNumberArrayValue|Omitted $numberArrayValue = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'string_value' => $this->stringValue,
            'number_value' => $this->numberValue,
            'string_array_value' => $this->stringArrayValue,
            'number_array_value' => $this->numberArrayValue,
        ];
    }
}
