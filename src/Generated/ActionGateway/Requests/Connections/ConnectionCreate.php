<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionCreate extends Fields
{
    /**
     * @param  list<string>|Omitted  $scopes
     */
    public function __construct(
        public string $provider,
        public string $userId,
        public string|Omitted $name = Omitted::Value,
        public bool|Omitted $reusableByTeam = Omitted::Value,
        public bool|Omitted $deletionProtected = Omitted::Value,
        public array|Omitted $scopes = Omitted::Value,
        public stdClass|Omitted $connectionParameters = Omitted::Value,
        public ConnectionCreateCredential|Omitted $credential = Omitted::Value,
        public string|Omitted $apiKey = Omitted::Value,
        public ConnectionCreateNetwork|Omitted $network = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'provider' => $this->provider,
            'user_id' => $this->userId,
            'name' => $this->name,
            'reusable_by_team' => $this->reusableByTeam,
            'deletion_protected' => $this->deletionProtected,
            'scopes' => $this->scopes,
            'connection_parameters' => $this->connectionParameters,
            'credential' => $this->credential,
            'api_key' => $this->apiKey,
            'network' => $this->network,
        ];
    }
}
