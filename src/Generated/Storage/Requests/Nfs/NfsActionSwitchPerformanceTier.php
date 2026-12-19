<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class NfsActionSwitchPerformanceTier extends Fields
{
    /**
     * @param  'resize'|'snapshot'|'attach'|'detach'|'reassign'|'switch_performance_tier'  $type
     */
    public function __construct(
        public string $type,
        public string|Omitted $region = Omitted::Value,
        public NfsActionSwitchPerformanceTierParams|Omitted $params = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'region' => $this->region,
            'params' => $this->params,
        ];
    }
}
