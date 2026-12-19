<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Endpoints;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointCreate extends Fields
{
    public function __construct(
        public string $name,
        public EndpointVersionSpec $version,
        public EndpointInsights|null|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'version' => $this->version,
            'insights' => $this->insights,
        ];
    }
}
