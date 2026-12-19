<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiPresignedUrlFile extends Fields
{
    public function __construct(
        public string|Omitted $fileName = Omitted::Value,
        public string|Omitted $fileSize = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'file_name' => $this->fileName,
            'file_size' => $this->fileSize,
        ];
    }
}
