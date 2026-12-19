<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\SpendAlerts;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class SpendAlertRequestScope extends Fields
{
    /**
     * @param  'account'  $type
     */
    public function __construct(
        public string $type,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
        ];
    }
}
