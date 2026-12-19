<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\SpacesKey;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class Key extends Fields
{
    /**
     * @param  list<Grant>|Omitted  $grants
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $grants = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'grants' => $this->grants,
        ];
    }
}
