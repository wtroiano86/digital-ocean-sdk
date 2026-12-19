<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\FunctionsAccessKey;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AccessKeyCreateRequest extends Fields
{
    public function __construct(
        public string $name,
        public string|Omitted $expiresIn = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'expires_in' => $this->expiresIn,
        ];
    }
}
