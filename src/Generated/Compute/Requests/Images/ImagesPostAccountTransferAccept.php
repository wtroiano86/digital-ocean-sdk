<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Images;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ImagesPostAccountTransferAccept extends Fields
{
    public function __construct(
        public int $transferId,
        public string $recipientUuid,
    ) {}

    public function fields(): array
    {
        return [
            'transfer_id' => $this->transferId,
            'recipient_uuid' => $this->recipientUuid,
        ];
    }
}
