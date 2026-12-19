<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Security;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateSuppressionRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $resources
     */
    public function __construct(
        public string|Omitted $ruleUuid = Omitted::Value,
        public array|Omitted $resources = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'rule_uuid' => $this->ruleUuid,
            'resources' => $this->resources,
        ];
    }
}
