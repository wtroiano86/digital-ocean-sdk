<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateScheduledIndexingInputPublic extends Fields
{
    /**
     * @param  list<int>|Omitted  $days
     */
    public function __construct(
        public array|Omitted $days = Omitted::Value,
        public string|Omitted $knowledgeBaseUuid = Omitted::Value,
        public string|Omitted $time = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'days' => $this->days,
            'knowledge_base_uuid' => $this->knowledgeBaseUuid,
            'time' => $this->time,
        ];
    }
}
