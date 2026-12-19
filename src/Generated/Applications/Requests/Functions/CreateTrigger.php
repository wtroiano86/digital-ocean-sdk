<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Functions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateTrigger extends Fields
{
    public function __construct(
        public string $name,
        public string $function,
        public string $type,
        public bool $isEnabled,
        public ScheduledDetails $scheduledDetails,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'function' => $this->function,
            'type' => $this->type,
            'is_enabled' => $this->isEnabled,
            'scheduled_details' => $this->scheduledDetails,
        ];
    }
}
