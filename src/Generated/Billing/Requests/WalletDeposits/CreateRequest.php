<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\WalletDeposits;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateRequest extends Fields
{
    public function __construct(
        public string $amount,
    ) {}

    public function fields(): array
    {
        return [
            'amount' => $this->amount,
        ];
    }
}
