<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PgbouncerAdvancedConfig extends Fields
{
    /**
     * @param  list<'extra_float_digits'|'search_path'>|Omitted  $ignoreStartupParameters
     * @param  'session'|'transaction'|'statement'|Omitted  $autodbPoolMode
     */
    public function __construct(
        public bool|Omitted $serverResetQueryAlways = Omitted::Value,
        public array|Omitted $ignoreStartupParameters = Omitted::Value,
        public int|Omitted $minPoolSize = Omitted::Value,
        public int|Omitted $serverLifetime = Omitted::Value,
        public int|Omitted $serverIdleTimeout = Omitted::Value,
        public int|Omitted $autodbPoolSize = Omitted::Value,
        public string|Omitted $autodbPoolMode = Omitted::Value,
        public int|Omitted $autodbMaxDbConnections = Omitted::Value,
        public int|Omitted $autodbIdleTimeout = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'server_reset_query_always' => $this->serverResetQueryAlways,
            'ignore_startup_parameters' => $this->ignoreStartupParameters,
            'min_pool_size' => $this->minPoolSize,
            'server_lifetime' => $this->serverLifetime,
            'server_idle_timeout' => $this->serverIdleTimeout,
            'autodb_pool_size' => $this->autodbPoolSize,
            'autodb_pool_mode' => $this->autodbPoolMode,
            'autodb_max_db_connections' => $this->autodbMaxDbConnections,
            'autodb_idle_timeout' => $this->autodbIdleTimeout,
        ];
    }
}
