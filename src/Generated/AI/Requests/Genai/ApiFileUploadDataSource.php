<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiFileUploadDataSource extends Fields
{
    public function __construct(
        public string|Omitted $originalFileName = Omitted::Value,
        public string|Omitted $sizeInBytes = Omitted::Value,
        public string|Omitted $storedObjectKey = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'original_file_name' => $this->originalFileName,
            'size_in_bytes' => $this->sizeInBytes,
            'stored_object_key' => $this->storedObjectKey,
        ];
    }
}
