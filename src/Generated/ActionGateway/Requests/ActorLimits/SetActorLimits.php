<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ActorLimits;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SetActorLimits extends Fields
{
    /**
     * @param  list<LimitOverride>  $overrides
     */
    public function __construct(
        public array $overrides,
    ) {}

    public function fields(): array
    {
        return [
            'overrides' => $this->overrides,
        ];
    }
}
