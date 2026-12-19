<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Projects;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class Project extends Fields
{
    /**
     * @param  'Development'|'Staging'|'Production'|Omitted  $environment
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $purpose = Omitted::Value,
        public string|Omitted $environment = Omitted::Value,
        public bool|Omitted $isDefault = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'purpose' => $this->purpose,
            'environment' => $this->environment,
            'is_default' => $this->isDefault,
        ];
    }
}
