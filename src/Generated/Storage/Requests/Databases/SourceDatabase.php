<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SourceDatabase extends Fields
{
    /**
     * @param  list<string>|Omitted  $ignoreDbs
     */
    public function __construct(
        public SourceDatabaseSource $source,
        public bool|Omitted $disableSsl = Omitted::Value,
        public array|Omitted $ignoreDbs = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'source' => $this->source,
            'disable_ssl' => $this->disableSsl,
            'ignore_dbs' => $this->ignoreDbs,
        ];
    }
}
