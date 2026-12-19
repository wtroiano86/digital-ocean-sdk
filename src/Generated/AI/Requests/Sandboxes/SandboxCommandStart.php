<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxCommandStart extends Fields
{
    /**
     * @param  list<string>|Omitted  $args
     */
    public function __construct(
        public string $cmd,
        public array|Omitted $args = Omitted::Value,
        public string|Omitted $cwd = Omitted::Value,
        public stdClass|Omitted $envVars = Omitted::Value,
        public bool|Omitted $stdin = Omitted::Value,
        public string|Omitted $timeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cmd' => $this->cmd,
            'args' => $this->args,
            'cwd' => $this->cwd,
            'env_vars' => $this->envVars,
            'stdin' => $this->stdin,
            'timeout_seconds' => $this->timeoutSeconds,
        ];
    }
}
