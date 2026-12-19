<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiGoogleDriveDataSource extends Fields
{
    public function __construct(
        public string|Omitted $folderId = Omitted::Value,
        public string|Omitted $refreshToken = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'folder_id' => $this->folderId,
            'refresh_token' => $this->refreshToken,
        ];
    }
}
