<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateProviderConnectionRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $scopes
     */
    public function __construct(
        public string $userId,
        public array|Omitted $scopes = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'user_id' => $this->userId,
            'scopes' => $this->scopes,
        ];
    }
}
