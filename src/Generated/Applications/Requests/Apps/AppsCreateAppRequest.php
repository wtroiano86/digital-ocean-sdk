<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsCreateAppRequest extends Fields
{
    public function __construct(
        public AppSpec $spec,
        public string|Omitted $projectId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'spec' => $this->spec,
            'project_id' => $this->projectId,
        ];
    }
}
