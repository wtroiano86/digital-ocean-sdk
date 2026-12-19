<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PatchSessionRequest extends Fields
{
    public function __construct(
        public bool|Omitted $resumeOnTopoff = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public bool|Omitted $keepWarm = Omitted::Value,
        public string|Omitted $manifestYaml = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'resume_on_topoff' => $this->resumeOnTopoff,
            'name' => $this->name,
            'keep_warm' => $this->keepWarm,
            'manifest_yaml' => $this->manifestYaml,
        ];
    }
}
