<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MongoAdvancedConfig extends Fields
{
    /**
     * @param  'local'|'available'|'majority'|Omitted  $defaultReadConcern
     */
    public function __construct(
        public string|Omitted $defaultReadConcern = Omitted::Value,
        public string|Omitted $defaultWriteConcern = Omitted::Value,
        public int|Omitted $transactionLifetimeLimitSeconds = Omitted::Value,
        public int|Omitted $slowOpThresholdMs = Omitted::Value,
        public int|Omitted $verbosity = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'default_read_concern' => $this->defaultReadConcern,
            'default_write_concern' => $this->defaultWriteConcern,
            'transaction_lifetime_limit_seconds' => $this->transactionLifetimeLimitSeconds,
            'slow_op_threshold_ms' => $this->slowOpThresholdMs,
            'verbosity' => $this->verbosity,
        ];
    }
}
