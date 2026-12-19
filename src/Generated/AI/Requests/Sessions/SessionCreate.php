<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sessions;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SessionCreate extends Fields
{
    /**
     * @param  list<string>|Omitted  $tools
     */
    public function __construct(
        public string $name,
        public string|Omitted $actorId = Omitted::Value,
        public SessionPolicy|null|Omitted $policy = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
        public SessionCreateConfig|Omitted $config = Omitted::Value,
        public SessionNetwork|Omitted $network = Omitted::Value,
        public SessionInsights|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'actorId' => $this->actorId,
            'policy' => $this->policy,
            'tools' => $this->tools,
            'config' => $this->config,
            'network' => $this->network,
            'insights' => $this->insights,
        ];
    }
}
