<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class BatchFileCreateRequest extends Fields
{
    public function __construct(
        public string $fileName,
    ) {}

    public function fields(): array
    {
        return [
            'file_name' => $this->fileName,
        ];
    }
}
