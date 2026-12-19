<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\PartnerAttachments;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PartnerAttachmentUpdatable1 extends Fields
{
    /**
     * @param  list<string>  $vpcIds
     */
    public function __construct(
        public array $vpcIds,
    ) {}

    public function fields(): array
    {
        return [
            'vpc_ids' => $this->vpcIds,
        ];
    }
}
