<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ReservedIPsActions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ReservedIpActionAssign extends Fields
{
    /**
     * @param  'assign'|'unassign'  $type
     */
    public function __construct(
        public string $type,
        public int $dropletId,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'droplet_id' => $this->dropletId,
        ];
    }
}
