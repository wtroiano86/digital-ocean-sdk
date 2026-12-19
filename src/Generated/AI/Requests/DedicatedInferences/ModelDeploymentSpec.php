<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ModelDeploymentSpec extends Fields
{
    /**
     * @param  'hugging_face'|Omitted  $modelProvider
     * @param  list<AcceleratorConfigSpec>|Omitted  $accelerators
     */
    public function __construct(
        public string|Omitted $modelId = Omitted::Value,
        public string|Omitted $modelSlug = Omitted::Value,
        public string|Omitted $modelProvider = Omitted::Value,
        public stdClass|Omitted $workloadConfig = Omitted::Value,
        public array|Omitted $accelerators = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'model_id' => $this->modelId,
            'model_slug' => $this->modelSlug,
            'model_provider' => $this->modelProvider,
            'workload_config' => $this->workloadConfig,
            'accelerators' => $this->accelerators,
        ];
    }
}
