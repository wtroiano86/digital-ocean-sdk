<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiRerankingConfiguration extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public string|Omitted $model = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'model' => $this->model,
        ];
    }
}
