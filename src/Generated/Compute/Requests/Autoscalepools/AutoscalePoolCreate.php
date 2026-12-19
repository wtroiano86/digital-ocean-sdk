<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Autoscalepools;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AutoscalePoolCreate extends Fields
{
    public function __construct(
        public string $name,
        public AutoscalePoolStaticConfig|AutoscalePoolDynamicConfig $config,
        public AutoscalePoolDropletTemplate $dropletTemplate,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'config' => $this->config,
            'droplet_template' => $this->dropletTemplate,
        ];
    }
}
