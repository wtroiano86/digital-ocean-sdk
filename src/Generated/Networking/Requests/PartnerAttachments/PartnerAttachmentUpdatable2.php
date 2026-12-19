<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\PartnerAttachments;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PartnerAttachmentUpdatable2 extends Fields
{
    public function __construct(
        public PartnerAttachmentUpdatable2Bgp|Omitted $bgp = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'bgp' => $this->bgp,
        ];
    }
}
