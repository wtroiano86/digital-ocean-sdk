<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Projects;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateDefaultRequest extends Fields
{
    /**
     * @param  'Development'|'Staging'|'Production'  $environment
     */
    public function __construct(
        public string $name,
        public string $description,
        public string $purpose,
        public string $environment,
        public bool $isDefault,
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
