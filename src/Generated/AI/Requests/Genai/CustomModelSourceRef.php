<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CustomModelSourceRef extends Fields
{
    /**
     * @param  'ACCESS_TYPE_UNSPECIFIED'|'ACCESS_TYPE_PUBLIC'|'ACCESS_TYPE_PRIVATE'|'ACCESS_TYPE_GATED'|Omitted  $accessType
     */
    public function __construct(
        public string|Omitted $accessType = Omitted::Value,
        public string|Omitted $bucket = Omitted::Value,
        public string|Omitted $commitSha = Omitted::Value,
        public string|Omitted $hfToken = Omitted::Value,
        public string|Omitted $prefix = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public string|Omitted $repoId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'access_type' => $this->accessType,
            'bucket' => $this->bucket,
            'commit_sha' => $this->commitSha,
            'hf_token' => $this->hfToken,
            'prefix' => $this->prefix,
            'region' => $this->region,
            'repo_id' => $this->repoId,
        ];
    }
}
