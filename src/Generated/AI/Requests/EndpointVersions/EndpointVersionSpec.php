<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointVersionSpec extends Fields
{
    /**
     * @param  'single'|'multiple'|'selected'|Omitted  $connectionSelection
     * @param  list<string>|Omitted  $additionalConnectionIds
     * @param  list<string>|Omitted  $selectedConnectionIds
     * @param  list<string>|Omitted  $tools
     */
    public function __construct(
        public string|Omitted $actorId = Omitted::Value,
        public string|Omitted $connectionSelection = Omitted::Value,
        public array|Omitted $additionalConnectionIds = Omitted::Value,
        public array|Omitted $selectedConnectionIds = Omitted::Value,
        public EndpointPolicy|null|Omitted $policy = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
        public EndpointConfig|Omitted $config = Omitted::Value,
        public EndpointNetwork|Omitted $network = Omitted::Value,
        public EndpointVersionSpecInsights|null|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'actor_id' => $this->actorId,
            'connection_selection' => $this->connectionSelection,
            'additional_connection_ids' => $this->additionalConnectionIds,
            'selected_connection_ids' => $this->selectedConnectionIds,
            'policy' => $this->policy,
            'tools' => $this->tools,
            'config' => $this->config,
            'network' => $this->network,
            'insights' => $this->insights,
        ];
    }
}
