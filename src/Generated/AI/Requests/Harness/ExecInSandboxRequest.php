<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ExecInSandboxRequest extends Fields
{
    /**
     * @param  list<string>  $argv
     */
    public function __construct(
        public array $argv,
        public string|Omitted $workdir = Omitted::Value,
        public stdClass|Omitted $env = Omitted::Value,
        public string|Omitted $stdin = Omitted::Value,
        public bool|Omitted $keepStdinOpen = Omitted::Value,
        public int|Omitted $timeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'argv' => $this->argv,
            'workdir' => $this->workdir,
            'env' => $this->env,
            'stdin' => $this->stdin,
            'keep_stdin_open' => $this->keepStdinOpen,
            'timeout_seconds' => $this->timeoutSeconds,
        ];
    }
}
