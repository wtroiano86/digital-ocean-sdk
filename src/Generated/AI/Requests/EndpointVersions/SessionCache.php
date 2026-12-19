<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SessionCache extends Fields
{
    /**
     * @param  list<string>|Omitted  $tools
     */
    public function __construct(
        public array|Omitted $tools = Omitted::Value,
        public bool|Omitted $allEligible = Omitted::Value,
        public int|Omitted $maxAgeSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tools' => $this->tools,
            'allEligible' => $this->allEligible,
            'maxAgeSeconds' => $this->maxAgeSeconds,
        ];
    }
}
