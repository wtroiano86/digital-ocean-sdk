<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Functions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ScheduledDetails extends Fields
{
    public function __construct(
        public string $cron,
        public ScheduledDetailsBody|null|Omitted $body = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cron' => $this->cron,
            'body' => $this->body,
        ];
    }
}
