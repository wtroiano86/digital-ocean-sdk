<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AppLogDestinationPapertrailSpec extends Fields
{
    public function __construct(
        public string $endpoint,
    ) {}

    public function fields(): array
    {
        return [
            'endpoint' => $this->endpoint,
        ];
    }
}
