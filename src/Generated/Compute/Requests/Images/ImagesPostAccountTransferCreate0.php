<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Images;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ImagesPostAccountTransferCreate0 extends Fields
{
    public function __construct(
        public string $recipientEmail,
    ) {}

    public function fields(): array
    {
        return [
            'recipient_email' => $this->recipientEmail,
        ];
    }
}
