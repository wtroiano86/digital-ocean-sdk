<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DatabaseBackup extends Fields
{
    public function __construct(
        public string $databaseName,
        public string|Omitted $backupCreatedAt = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'database_name' => $this->databaseName,
            'backup_created_at' => $this->backupCreatedAt,
        ];
    }
}
