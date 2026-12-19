<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\McpServers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class McpServerCreate extends Fields
{
    /**
     * @param  'streamable_http'|Omitted  $transport
     * @param  'none'|'secret'|'connection'|Omitted  $credentialRefSource
     * @param  list<string>|Omitted  $oauthScopes
     * @param  'team'|'user'|Omitted  $scope
     * @param  'none'|'no_auth'|Omitted  $accessMode
     */
    public function __construct(
        public string $serverRef,
        public string $endpoint,
        public string|Omitted $transport = Omitted::Value,
        public string|Omitted $credentialRefSource = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $credentialRef = Omitted::Value,
        public string|Omitted $apiKey = Omitted::Value,
        public string|Omitted $oauthClientId = Omitted::Value,
        public string|Omitted $oauthClientSecret = Omitted::Value,
        public string|Omitted $oauthAuthorizeUrl = Omitted::Value,
        public string|Omitted $oauthTokenUrl = Omitted::Value,
        public array|Omitted $oauthScopes = Omitted::Value,
        public string|Omitted $oauthAuthorizationTtlSeconds = Omitted::Value,
        public McpServerNetwork|null|Omitted $network = Omitted::Value,
        public string|Omitted $scope = Omitted::Value,
        public string|Omitted $credentialId = Omitted::Value,
        public string|Omitted $accessMode = Omitted::Value,
        public int|Omitted $discoveriesPerMinute = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'serverRef' => $this->serverRef,
            'endpoint' => $this->endpoint,
            'transport' => $this->transport,
            'credentialRefSource' => $this->credentialRefSource,
            'description' => $this->description,
            'credentialRef' => $this->credentialRef,
            'api_key' => $this->apiKey,
            'oauth_client_id' => $this->oauthClientId,
            'oauth_client_secret' => $this->oauthClientSecret,
            'oauth_authorize_url' => $this->oauthAuthorizeUrl,
            'oauth_token_url' => $this->oauthTokenUrl,
            'oauth_scopes' => $this->oauthScopes,
            'oauth_authorization_ttl_seconds' => $this->oauthAuthorizationTtlSeconds,
            'network' => $this->network,
            'scope' => $this->scope,
            'credential_id' => $this->credentialId,
            'access_mode' => $this->accessMode,
            'discoveries_per_minute' => $this->discoveriesPerMinute,
        ];
    }
}
