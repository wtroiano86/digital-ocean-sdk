<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxExecStart extends Fields
{
    /**
     * @param  list<string>|Omitted  $argv
     */
    public function __construct(
        public array|Omitted $argv = Omitted::Value,
        public string|Omitted $workdir = Omitted::Value,
        public stdClass|Omitted $envVars = Omitted::Value,
        public string|Omitted $timeoutSeconds = Omitted::Value,
        public bool|Omitted $keepStdinOpen = Omitted::Value,
        public SandboxExecPty|Omitted $pty = Omitted::Value,
        public string|Omitted $stdin = Omitted::Value,
        public bool|Omitted $keepAlive = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'argv' => $this->argv,
            'workdir' => $this->workdir,
            'env_vars' => $this->envVars,
            'timeout_seconds' => $this->timeoutSeconds,
            'keep_stdin_open' => $this->keepStdinOpen,
            'pty' => $this->pty,
            'stdin' => $this->stdin,
            'keep_alive' => $this->keepAlive,
        ];
    }
}
