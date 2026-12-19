<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiDropboxDataSource extends Fields
{
    public function __construct(
        public string|Omitted $folder = Omitted::Value,
        public string|Omitted $refreshToken = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'folder' => $this->folder,
            'refresh_token' => $this->refreshToken,
        ];
    }
}
