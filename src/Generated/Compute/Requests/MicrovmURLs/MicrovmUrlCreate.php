<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\MicrovmURLs;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmUrlCreate extends Fields
{
    public function __construct(
        public int|Omitted $port = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'port' => $this->port,
        ];
    }
}
