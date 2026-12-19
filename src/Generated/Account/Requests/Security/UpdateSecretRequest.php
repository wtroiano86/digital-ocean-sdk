<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Security;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateSecretRequest extends Fields
{
    public function __construct(
        public string $region,
        public int $version,
        public stdClass $values,
    ) {}

    public function fields(): array
    {
        return [
            'region' => $this->region,
            'version' => $this->version,
            'values' => $this->values,
        ];
    }
}
