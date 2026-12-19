<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateKnowledgeBaseDataSourceInputPublic extends Fields
{
    /**
     * @param  'CHUNKING_ALGORITHM_UNKNOWN'|'CHUNKING_ALGORITHM_SECTION_BASED'|'CHUNKING_ALGORITHM_HIERARCHICAL'|'CHUNKING_ALGORITHM_SEMANTIC'|'CHUNKING_ALGORITHM_FIXED_LENGTH'|Omitted  $chunkingAlgorithm
     */
    public function __construct(
        public ApiAWSDataSource|Omitted $awsDataSource = Omitted::Value,
        public string|Omitted $chunkingAlgorithm = Omitted::Value,
        public ApiChunkingOptions|Omitted $chunkingOptions = Omitted::Value,
        public string|Omitted $knowledgeBaseUuid = Omitted::Value,
        public ApiSpacesDataSource|Omitted $spacesDataSource = Omitted::Value,
        public ApiWebCrawlerDataSource|Omitted $webCrawlerDataSource = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'aws_data_source' => $this->awsDataSource,
            'chunking_algorithm' => $this->chunkingAlgorithm,
            'chunking_options' => $this->chunkingOptions,
            'knowledge_base_uuid' => $this->knowledgeBaseUuid,
            'spaces_data_source' => $this->spacesDataSource,
            'web_crawler_data_source' => $this->webCrawlerDataSource,
        ];
    }
}
