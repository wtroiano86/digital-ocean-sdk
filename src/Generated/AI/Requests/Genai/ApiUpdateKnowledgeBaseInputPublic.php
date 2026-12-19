<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateKnowledgeBaseInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $databaseId = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public ApiRerankingConfiguration|Omitted $rerankingConfig = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public string|Omitted $uuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'database_id' => $this->databaseId,
            'name' => $this->name,
            'project_id' => $this->projectId,
            'reranking_config' => $this->rerankingConfig,
            'tags' => $this->tags,
            'uuid' => $this->uuid,
        ];
    }
}
