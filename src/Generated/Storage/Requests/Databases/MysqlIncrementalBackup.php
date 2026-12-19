<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MysqlIncrementalBackup extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public string|Omitted $fullBackupWeekSchedule = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'full_backup_week_schedule' => $this->fullBackupWeekSchedule,
        ];
    }
}
