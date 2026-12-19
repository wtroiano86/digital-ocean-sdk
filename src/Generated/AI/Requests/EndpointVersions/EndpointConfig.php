<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointConfig extends Fields
{
    /**
     * @param  list<string>|Omitted  $preloadTools
     */
    public function __construct(
        public array|Omitted $preloadTools = Omitted::Value,
        public stdClass|Omitted $outputViews = Omitted::Value,
        public string|Omitted $customInstructions = Omitted::Value,
        public SessionCache|Omitted $cache = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'preloadTools' => $this->preloadTools,
            'outputViews' => $this->outputViews,
            'customInstructions' => $this->customInstructions,
            'cache' => $this->cache,
        ];
    }
}
