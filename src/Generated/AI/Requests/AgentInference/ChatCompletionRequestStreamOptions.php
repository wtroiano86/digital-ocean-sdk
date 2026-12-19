<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\AgentInference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ChatCompletionRequestStreamOptions extends Fields
{
    public function __construct(
        public bool|Omitted $includeUsage = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'include_usage' => $this->includeUsage,
        ];
    }
}
