<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateEvictionPolicyRequest extends Fields
{
    /**
     * @param  'noeviction'|'allkeys_lru'|'allkeys_random'|'volatile_lru'|'volatile_random'|'volatile_ttl'  $evictionPolicy
     */
    public function __construct(
        public string $evictionPolicy,
    ) {}

    public function fields(): array
    {
        return [
            'eviction_policy' => $this->evictionPolicy,
        ];
    }
}
