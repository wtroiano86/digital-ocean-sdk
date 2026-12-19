<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class BatchCreateRequest extends Fields
{
    /**
     * @param  'openai'|'anthropic'  $provider
     * @param  '24h'  $completionWindow
     * @param  '/v1/responses'|'/v1/chat/completions'|Omitted  $endpoint
     */
    public function __construct(
        public string $fileId,
        public string $provider,
        public string $completionWindow,
        public string $requestId,
        public string|Omitted $endpoint = Omitted::Value,
        public stdClass|null|Omitted $metadata = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'file_id' => $this->fileId,
            'provider' => $this->provider,
            'completion_window' => $this->completionWindow,
            'request_id' => $this->requestId,
            'endpoint' => $this->endpoint,
            'metadata' => $this->metadata,
        ];
    }
}
