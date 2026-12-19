<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class TriggerOutputWrite extends Fields
{
    /**
     * @param  'none'|'email'|'slack'  $mode
     */
    public function __construct(
        public string $mode,
        public string|Omitted $email = Omitted::Value,
        public SlackOutputWrite|Omitted $slack = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'mode' => $this->mode,
            'email' => $this->email,
            'slack' => $this->slack,
        ];
    }
}
