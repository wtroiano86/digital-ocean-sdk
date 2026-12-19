<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VectorDatabases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class VectordbRestoreBackupRequest extends Fields
{
    public function __construct(
        public string|Omitted $backupId = Omitted::Value,
        public string|Omitted $id = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'backup_id' => $this->backupId,
            'id' => $this->id,
        ];
    }
}
