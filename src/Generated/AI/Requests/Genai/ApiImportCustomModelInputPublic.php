<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiImportCustomModelInputPublic extends Fields
{
    /**
     * @param  'SOURCE_TYPE_UNSPECIFIED'|'SOURCE_TYPE_HUGGINGFACE'|'SOURCE_TYPE_SPACES_BUCKET'|'SOURCE_TYPE_SDK_UPLOAD'|'SOURCE_TYPE_FINE_TUNING'|Omitted  $sourceType
     */
    public function __construct(
        public bool|Omitted $acceptHfTokenStorage = Omitted::Value,
        public bool|Omitted $acceptTermsAndConditions = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $preferredGpuRegion = Omitted::Value,
        public CustomModelSourceRef|Omitted $sourceRef = Omitted::Value,
        public string|Omitted $sourceType = Omitted::Value,
        public CustomModelTags|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'accept_hf_token_storage' => $this->acceptHfTokenStorage,
            'accept_terms_and_conditions' => $this->acceptTermsAndConditions,
            'description' => $this->description,
            'name' => $this->name,
            'preferred_gpu_region' => $this->preferredGpuRegion,
            'source_ref' => $this->sourceRef,
            'source_type' => $this->sourceType,
            'tags' => $this->tags,
        ];
    }
}
