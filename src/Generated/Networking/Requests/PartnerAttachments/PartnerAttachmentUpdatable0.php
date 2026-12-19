<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\PartnerAttachments;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PartnerAttachmentUpdatable0 extends Fields
{
    public function __construct(
        public string $name,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
