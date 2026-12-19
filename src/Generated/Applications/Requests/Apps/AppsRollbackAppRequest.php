<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsRollbackAppRequest extends Fields
{
    public function __construct(
        public string|Omitted $deploymentId = Omitted::Value,
        public bool|Omitted $skipPin = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'deployment_id' => $this->deploymentId,
            'skip_pin' => $this->skipPin,
        ];
    }
}
