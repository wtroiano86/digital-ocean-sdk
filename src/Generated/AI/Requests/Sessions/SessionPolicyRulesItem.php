<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sessions;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SessionPolicyRulesItem extends Fields
{
    /**
     * @param  'allow'|'ask'|'deny'|Omitted  $action
     */
    public function __construct(
        public string|Omitted $tool = Omitted::Value,
        public stdClass|Omitted $match = Omitted::Value,
        public string|Omitted $action = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tool' => $this->tool,
            'match' => $this->match,
            'action' => $this->action,
        ];
    }
}
