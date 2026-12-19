<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AsyncInvokeRequest extends Fields
{
    /**
     * @param  list<AsyncInvokeRequestTagsItem>|null|Omitted  $tags
     */
    public function __construct(
        public string $modelId,
        public AsyncInvokeRequestInput $input,
        public array|null|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model_id' => $this->modelId,
            'input' => $this->input,
            'tags' => $this->tags,
        ];
    }
}
