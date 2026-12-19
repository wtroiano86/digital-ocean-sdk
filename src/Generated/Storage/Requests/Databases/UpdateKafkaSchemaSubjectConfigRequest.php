<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class UpdateKafkaSchemaSubjectConfigRequest extends Fields
{
    /**
     * @param  'NONE'|'BACKWARD'|'BACKWARD_TRANSITIVE'|'FORWARD'|'FORWARD_TRANSITIVE'|'FULL'|'FULL_TRANSITIVE'  $compatibilityLevel
     */
    public function __construct(
        public string $compatibilityLevel,
    ) {}

    public function fields(): array
    {
        return [
            'compatibility_level' => $this->compatibilityLevel,
        ];
    }
}
