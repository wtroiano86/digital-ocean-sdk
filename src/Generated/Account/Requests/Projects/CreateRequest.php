<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Projects;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateRequest extends Fields
{
    /**
     * @param  'Development'|'Staging'|'Production'|Omitted  $environment
     */
    public function __construct(
        public string $name,
        public string $purpose,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $environment = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'purpose' => $this->purpose,
            'description' => $this->description,
            'environment' => $this->environment,
        ];
    }
}
