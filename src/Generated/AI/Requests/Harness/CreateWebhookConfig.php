<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateWebhookConfig extends Fields
{
    /**
     * @param  'github'|'gitlab'|'custom'|Omitted  $provider
     */
    public function __construct(
        public string|Omitted $provider = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'provider' => $this->provider,
        ];
    }
}
