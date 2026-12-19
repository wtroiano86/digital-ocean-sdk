<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiDropboxOauth2GetTokensInput extends Fields
{
    public function __construct(
        public string|Omitted $code = Omitted::Value,
        public string|Omitted $redirectUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'code' => $this->code,
            'redirect_url' => $this->redirectUrl,
        ];
    }
}
