<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Domains;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DomainRecordMx extends Fields
{
    public function __construct(
        public string $type,
        public string $data,
        public ?int $priority,
        public string|Omitted $name = Omitted::Value,
        public int|null|Omitted $port = Omitted::Value,
        public int|Omitted $ttl = Omitted::Value,
        public int|null|Omitted $weight = Omitted::Value,
        public int|null|Omitted $flags = Omitted::Value,
        public string|null|Omitted $tag = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
            'data' => $this->data,
            'priority' => $this->priority,
            'name' => $this->name,
            'port' => $this->port,
            'ttl' => $this->ttl,
            'weight' => $this->weight,
            'flags' => $this->flags,
            'tag' => $this->tag,
        ];
    }
}
