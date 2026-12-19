<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateKnowledgeBaseInputPublic extends Fields
{
    /**
     * @param  list<ApiKBDataSource>|Omitted  $datasources
     * @param  'OPEN_SEARCH_PLAN_SIZE_UNSPECIFIED'|'OPEN_SEARCH_PLAN_SIZE_SMALL'|'OPEN_SEARCH_PLAN_SIZE_MEDIUM'|'OPEN_SEARCH_PLAN_SIZE_LARGE'|'OPEN_SEARCH_PLAN_SIZE_EXTRA_LARGE'|Omitted  $size
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $databaseId = Omitted::Value,
        public array|Omitted $datasources = Omitted::Value,
        public string|Omitted $embeddingModelUuid = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public ApiRerankingConfiguration|Omitted $rerankingConfig = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'database_id' => $this->databaseId,
            'datasources' => $this->datasources,
            'embedding_model_uuid' => $this->embeddingModelUuid,
            'name' => $this->name,
            'project_id' => $this->projectId,
            'region' => $this->region,
            'reranking_config' => $this->rerankingConfig,
            'size' => $this->size,
            'tags' => $this->tags,
            'vpc_uuid' => $this->vpcUuid,
        ];
    }
}
