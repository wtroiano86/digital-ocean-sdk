<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ResolveHitlRequest extends Fields
{
    /**
     * @param  'HITL_OUTCOME_UNSPECIFIED'|'HITL_OUTCOME_APPROVE'|'HITL_OUTCOME_REJECT'|'HITL_OUTCOME_DEFER'  $outcome
     * @param  'RESOLUTION_SOURCE_UNSPECIFIED'|'RESOLUTION_SOURCE_INLINE_KEYSTROKE'|'RESOLUTION_SOURCE_OUT_OF_BAND'|Omitted  $source
     */
    public function __construct(
        public string $outcome,
        public string|Omitted $reason = Omitted::Value,
        public string|Omitted $source = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'outcome' => $this->outcome,
            'reason' => $this->reason,
            'source' => $this->source,
        ];
    }
}
