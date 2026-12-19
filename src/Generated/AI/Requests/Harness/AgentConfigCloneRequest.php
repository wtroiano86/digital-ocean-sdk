<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AgentConfigCloneRequest extends Fields
{
    public function __construct(
        public string $name,
        public stdClass|Omitted $secrets = Omitted::Value,
        public stdClass|Omitted $oauthAssignments = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'secrets' => $this->secrets,
            'oauth_assignments' => $this->oauthAssignments,
        ];
    }
}
