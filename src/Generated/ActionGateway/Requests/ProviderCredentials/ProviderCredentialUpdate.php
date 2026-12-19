<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ProviderCredentials;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ProviderCredentialUpdate extends Fields
{
    public function __construct(
        public string|Omitted $displayName = Omitted::Value,
        public string|Omitted $apiKey = Omitted::Value,
        public string|Omitted $clientId = Omitted::Value,
        public string|Omitted $clientSecret = Omitted::Value,
        public string|Omitted $baseUrl = Omitted::Value,
        public stdClass|Omitted $credentialParameters = Omitted::Value,
        public bool|Omitted $reusableByTeam = Omitted::Value,
        public bool|Omitted $skipApiKeyVerification = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'display_name' => $this->displayName,
            'api_key' => $this->apiKey,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'base_url' => $this->baseUrl,
            'credential_parameters' => $this->credentialParameters,
            'reusable_by_team' => $this->reusableByTeam,
            'skip_api_key_verification' => $this->skipApiKeyVerification,
        ];
    }
}
