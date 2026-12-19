<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateSinkRequest extends Fields
{
    /**
     * @param  list<SinkResource>|Omitted  $resources
     */
    public function __construct(
        public string|Omitted $destinationUuid = Omitted::Value,
        public array|Omitted $resources = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'destination_uuid' => $this->destinationUuid,
            'resources' => $this->resources,
        ];
    }
}
