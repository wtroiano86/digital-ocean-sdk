<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateModelEvalDatasetUploadPresignedUrlsInputPublic extends Fields
{
    /**
     * @param  list<ApiPresignedUrlFile>|Omitted  $files
     */
    public function __construct(
        public array|Omitted $files = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'files' => $this->files,
        ];
    }
}
