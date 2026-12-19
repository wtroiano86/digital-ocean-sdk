<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostgresAdvancedConfigPgaudit extends Fields
{
    /**
     * @param  list<'read'|'write'|'function'|'role'|'ddl'|'misc'|'misc_set'|'all'>|Omitted  $log
     */
    public function __construct(
        public bool|Omitted $featureEnabled = Omitted::Value,
        public array|Omitted $log = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'feature_enabled' => $this->featureEnabled,
            'log' => $this->log,
        ];
    }
}
