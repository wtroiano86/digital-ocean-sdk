<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\GatewaySessionApprovals;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ApprovalDecision extends Fields
{
    /**
     * @param  'approve'|'deny'  $decision
     */
    public function __construct(
        public string $decision,
    ) {}

    public function fields(): array
    {
        return [
            'decision' => $this->decision,
        ];
    }
}
