<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\WalletAutoReload;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PatchRequest extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public string|Omitted $amount = Omitted::Value,
        public string|Omitted $threshold = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'amount' => $this->amount,
            'threshold' => $this->threshold,
        ];
    }
}
