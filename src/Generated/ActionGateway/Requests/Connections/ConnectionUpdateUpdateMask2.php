<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionUpdateUpdateMask2 extends Fields
{
    /**
     * @param  list<string>|Omitted  $paths
     */
    public function __construct(
        public array|Omitted $paths = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'paths' => $this->paths,
        ];
    }
}
