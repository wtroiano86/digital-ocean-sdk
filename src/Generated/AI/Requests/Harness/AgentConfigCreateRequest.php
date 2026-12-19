<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AgentConfigCreateRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $manifestYaml,
        public InsightsOptIn|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'manifest_yaml' => $this->manifestYaml,
            'insights' => $this->insights,
        ];
    }
}
