<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DedicatedInferenceUpdateRequestAccessTokens extends Fields
{
    public function __construct(
        public string|Omitted $huggingFaceToken = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'hugging_face_token' => $this->huggingFaceToken,
        ];
    }
}
