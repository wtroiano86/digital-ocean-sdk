<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DestinationRequest extends Fields
{
    /**
     * @param  'opensearch_dbaas'|'opensearch_ext'  $type
     */
    public function __construct(
        public string $type,
        public OpensearchConfigRequest $config,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'config' => $this->config,
            'name' => $this->name,
        ];
    }
}
