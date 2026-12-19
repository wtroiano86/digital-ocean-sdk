<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SourceDatabaseSource extends Fields
{
    public function __construct(
        public string|Omitted $host = Omitted::Value,
        public int|Omitted $port = Omitted::Value,
        public string|Omitted $dbname = Omitted::Value,
        public string|Omitted $username = Omitted::Value,
        public string|Omitted $password = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'dbname' => $this->dbname,
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
