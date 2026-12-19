<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Organizations;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class TeamInvitation extends Fields
{
    /**
     * @param  'member'|'biller'|'billing viewer'|'resource viewer'|'modifier'  $role
     */
    public function __construct(
        public string $email,
        public string $role,
    ) {}

    public function fields(): array
    {
        return [
            'email' => $this->email,
            'role' => $this->role,
        ];
    }
}
