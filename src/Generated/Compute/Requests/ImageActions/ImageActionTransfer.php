<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ImageActions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ImageActionTransfer extends Fields
{
    /**
     * @param  'convert'|'transfer'  $type
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'  $region
     */
    public function __construct(
        public string $type,
        public string $region,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'region' => $this->region,
        ];
    }
}
