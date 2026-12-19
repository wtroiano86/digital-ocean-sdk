<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\EndpointVersions;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class EndpointPolicyRulesItem extends Fields
{
    /**
     * @param  'allow'|'ask'|'deny'  $action
     */
    public function __construct(
        public string $tool,
        public string $action,
        public stdClass|Omitted $match = Omitted::Value,
        public string|Omitted $connectionId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'tool' => $this->tool,
            'action' => $this->action,
            'match' => $this->match,
            'connectionId' => $this->connectionId,
        ];
    }
}
