<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Registry;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RegistryCreate extends Fields
{
    /**
     * @param  'starter'|'basic'|'professional'  $subscriptionTierSlug
     * @param  'nyc3'|'sfo3'|'ams3'|'sgp1'|'fra1'|Omitted  $region
     */
    public function __construct(
        public string $name,
        public string $subscriptionTierSlug,
        public string|Omitted $region = Omitted::Value,
        public RegistryInsightsOptIn|null|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'subscription_tier_slug' => $this->subscriptionTierSlug,
            'region' => $this->region,
            'insights' => $this->insights,
        ];
    }
}
