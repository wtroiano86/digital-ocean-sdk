<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateImageRequest extends Fields
{
    /**
     * @param  'auto'|'1536x1024'|'1024x1536'|Omitted  $size
     */
    public function __construct(
        public string $prompt,
        public string $model,
        public int $n,
        public string|null|Omitted $moderation = Omitted::Value,
        public string|null|Omitted $background = Omitted::Value,
        public string|null|Omitted $outputFormat = Omitted::Value,
        public int|null|Omitted $outputCompression = Omitted::Value,
        public string|null|Omitted $quality = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
        public bool|null|Omitted $stream = Omitted::Value,
        public int|null|Omitted $partialImages = Omitted::Value,
        public string|null|Omitted $user = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'prompt' => $this->prompt,
            'model' => $this->model,
            'n' => $this->n,
            'moderation' => $this->moderation,
            'background' => $this->background,
            'output_format' => $this->outputFormat,
            'output_compression' => $this->outputCompression,
            'quality' => $this->quality,
            'size' => $this->size,
            'stream' => $this->stream,
            'partial_images' => $this->partialImages,
            'user' => $this->user,
        ];
    }
}
