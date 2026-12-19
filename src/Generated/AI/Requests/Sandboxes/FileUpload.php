<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class FileUpload extends Fields
{
    public function __construct(
        public string $path,
        public bool|Omitted $isArchive = Omitted::Value,
        public int|Omitted $sizeBytes = Omitted::Value,
        public string|Omitted $sha256 = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'is_archive' => $this->isArchive,
            'size_bytes' => $this->sizeBytes,
            'sha256' => $this->sha256,
        ];
    }
}
