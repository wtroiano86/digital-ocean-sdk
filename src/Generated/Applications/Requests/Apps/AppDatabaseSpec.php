<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppDatabaseSpec extends Fields
{
    /**
     * @param  'UNSET'|'MYSQL'|'PG'|'REDIS'|'MONGODB'|'KAFKA'|'OPENSEARCH'|'VALKEY'|Omitted  $engine
     */
    public function __construct(
        public string $name,
        public string|Omitted $clusterName = Omitted::Value,
        public string|Omitted $dbName = Omitted::Value,
        public string|Omitted $dbUser = Omitted::Value,
        public string|Omitted $engine = Omitted::Value,
        public bool|Omitted $production = Omitted::Value,
        public string|Omitted $version = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'cluster_name' => $this->clusterName,
            'db_name' => $this->dbName,
            'db_user' => $this->dbUser,
            'engine' => $this->engine,
            'production' => $this->production,
            'version' => $this->version,
        ];
    }
}
