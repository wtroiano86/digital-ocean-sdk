<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiStartKnowledgeBaseIndexingJobInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $dataSourceUuids
     */
    public function __construct(
        public array|Omitted $dataSourceUuids = Omitted::Value,
        public string|Omitted $knowledgeBaseUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'data_source_uuids' => $this->dataSourceUuids,
            'knowledge_base_uuid' => $this->knowledgeBaseUuid,
        ];
    }
}
