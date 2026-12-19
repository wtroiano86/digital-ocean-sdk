<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Organizations;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateTeamRequest extends Fields
{
    /**
     * @param  list<TeamInvitation>|Omitted  $invitations
     */
    public function __construct(
        public string $name,
        public array|Omitted $invitations = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'invitations' => $this->invitations,
        ];
    }
}
