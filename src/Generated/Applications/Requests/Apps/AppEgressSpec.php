<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppEgressSpec extends Fields
{
    /**
     * @param  'AUTOASSIGN'|'DEDICATED_IP'|Omitted  $type
     */
    public function __construct(
        public string|Omitted $type = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
        ];
    }
}
