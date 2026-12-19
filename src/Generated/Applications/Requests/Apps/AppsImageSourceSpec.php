<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsImageSourceSpec extends Fields
{
    /**
     * @param  'DOCKER_HUB'|'DOCR'|'GHCR'|Omitted  $registryType
     */
    public function __construct(
        public string|Omitted $registry = Omitted::Value,
        public string|Omitted $registryType = Omitted::Value,
        public string|Omitted $registryCredentials = Omitted::Value,
        public string|Omitted $repository = Omitted::Value,
        public string|Omitted $tag = Omitted::Value,
        public string|Omitted $digest = Omitted::Value,
        public AppsImageSourceSpecDeployOnPush|Omitted $deployOnPush = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'registry' => $this->registry,
            'registry_type' => $this->registryType,
            'registry_credentials' => $this->registryCredentials,
            'repository' => $this->repository,
            'tag' => $this->tag,
            'digest' => $this->digest,
            'deploy_on_push' => $this->deployOnPush,
        ];
    }
}
