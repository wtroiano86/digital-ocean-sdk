<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateSessionConfigRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $configId,
        public bool|Omitted $resumeOnTopoff = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public string|Omitted $workspaceId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'config_id' => $this->configId,
            'resume_on_topoff' => $this->resumeOnTopoff,
            'region' => $this->region,
            'workspace_id' => $this->workspaceId,
        ];
    }
}
