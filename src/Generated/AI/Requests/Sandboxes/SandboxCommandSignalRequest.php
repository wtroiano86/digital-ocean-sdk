<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxCommandSignalRequest extends Fields
{
    /**
     * @param  'SANDBOX_COMMAND_SIGNAL_UNSPECIFIED'|'SANDBOX_COMMAND_SIGNAL_SIGTERM'|'SANDBOX_COMMAND_SIGNAL_SIGKILL'|Omitted  $signal
     */
    public function __construct(
        public string|Omitted $signal = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'signal' => $this->signal,
        ];
    }
}
