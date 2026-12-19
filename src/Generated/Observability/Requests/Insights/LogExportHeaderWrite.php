<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Insights;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LogExportHeaderWrite extends Fields
{
    public function __construct(
        public string $name,
        public string|Omitted $value = Omitted::Value,
        public bool|Omitted $secret = Omitted::Value,
        public bool|Omitted $secretConfigured = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'value' => $this->value,
            'secret' => $this->secret,
            'secret_configured' => $this->secretConfigured,
        ];
    }
}
