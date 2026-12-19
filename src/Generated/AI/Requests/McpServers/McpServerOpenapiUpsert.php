<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerOpenapiUpsert extends Fields
{
    /**
     * @param  'none'|'secret'|'user_api_key'|'connection'|Omitted  $credentialRefSource
     * @param  'team'|'user'|Omitted  $scope
     * @param  list<string>|Omitted  $oauthScopes
     */
    public function __construct(
        public string $spec,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $credentialRefSource = Omitted::Value,
        public string|Omitted $credentialRef = Omitted::Value,
        public string|Omitted $apiKey = Omitted::Value,
        public string|Omitted $scope = Omitted::Value,
        public string|Omitted $oauthClientId = Omitted::Value,
        public string|Omitted $oauthClientSecret = Omitted::Value,
        public array|Omitted $oauthScopes = Omitted::Value,
        public string|Omitted $oauthAuthorizationTtlSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'spec' => $this->spec,
            'description' => $this->description,
            'credentialRefSource' => $this->credentialRefSource,
            'credentialRef' => $this->credentialRef,
            'api_key' => $this->apiKey,
            'scope' => $this->scope,
            'oauthClientId' => $this->oauthClientId,
            'oauthClientSecret' => $this->oauthClientSecret,
            'oauthScopes' => $this->oauthScopes,
            'oauthAuthorizationTtlSeconds' => $this->oauthAuthorizationTtlSeconds,
        ];
    }
}
