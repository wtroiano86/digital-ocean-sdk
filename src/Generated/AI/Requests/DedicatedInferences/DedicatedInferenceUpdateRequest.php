<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DedicatedInferenceUpdateRequest extends Fields
{
    public function __construct(
        public DedicatedInferenceSpec|Omitted $spec = Omitted::Value,
        public DedicatedInferenceUpdateRequestAccessTokens|Omitted $accessTokens = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'spec' => $this->spec,
            'access_tokens' => $this->accessTokens,
        ];
    }
}
