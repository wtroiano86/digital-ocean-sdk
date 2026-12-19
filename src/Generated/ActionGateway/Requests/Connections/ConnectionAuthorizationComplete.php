<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Connections;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ConnectionAuthorizationComplete extends Fields
{
    public function __construct(
        public string $state,
        public string|Omitted $code = Omitted::Value,
        public string|Omitted $error = Omitted::Value,
        public string|Omitted $errorDescription = Omitted::Value,
        public string|Omitted $pickedFileIds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'state' => $this->state,
            'code' => $this->code,
            'error' => $this->error,
            'error_description' => $this->errorDescription,
            'picked_file_ids' => $this->pickedFileIds,
        ];
    }
}
