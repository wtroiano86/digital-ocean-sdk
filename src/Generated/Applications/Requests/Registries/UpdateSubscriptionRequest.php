<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Registries;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateSubscriptionRequest extends Fields
{
    /**
     * @param  'starter'|'basic'|'professional'|Omitted  $tierSlug
     */
    public function __construct(
        public string|Omitted $tierSlug = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tier_slug' => $this->tierSlug,
        ];
    }
}
