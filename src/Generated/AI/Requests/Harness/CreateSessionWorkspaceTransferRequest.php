<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateSessionWorkspaceTransferRequest extends Fields
{
    /**
     * @param  'upload'|'download'  $direction
     */
    public function __construct(
        public string $direction,
        public string $path,
        public bool|Omitted $isArchive = Omitted::Value,
        public bool|Omitted $asArchive = Omitted::Value,
        public int|Omitted $sizeBytes = Omitted::Value,
        public string|Omitted $sha256 = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'direction' => $this->direction,
            'path' => $this->path,
            'is_archive' => $this->isArchive,
            'as_archive' => $this->asArchive,
            'size_bytes' => $this->sizeBytes,
            'sha256' => $this->sha256,
        ];
    }
}
