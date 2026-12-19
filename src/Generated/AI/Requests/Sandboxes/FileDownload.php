<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class FileDownload extends Fields
{
    public function __construct(
        public string $path,
        public bool|Omitted $asArchive = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'as_archive' => $this->asArchive,
        ];
    }
}
