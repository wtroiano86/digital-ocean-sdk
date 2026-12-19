<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreateCredential extends Fields
{
    public function __construct(
        public stdClass|Omitted $digitaloceanOauth = Omitted::Value,
        public ConnectionCreateCredentialTeamCredential|Omitted $teamCredential = Omitted::Value,
        public ConnectionCreateCredentialSavedOauth|Omitted $savedOauth = Omitted::Value,
        public stdClass|Omitted $none = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'digitalocean_oauth' => $this->digitaloceanOauth,
            'team_credential' => $this->teamCredential,
            'saved_oauth' => $this->savedOauth,
            'none' => $this->none,
        ];
    }
}
