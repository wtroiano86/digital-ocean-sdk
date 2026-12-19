<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentTool extends Fields
{
    /**
     * @param  list<string>|Omitted  $tools
     * @param  list<string>|Omitted  $preloadTools
     */
    public function __construct(
        public string $name,
        public string|Omitted $url = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
        public array|Omitted $preloadTools = Omitted::Value,
        public SandboxAgentToolAuth|Omitted $auth = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'url' => $this->url,
            'tools' => $this->tools,
            'preload_tools' => $this->preloadTools,
            'auth' => $this->auth,
        ];
    }
}
