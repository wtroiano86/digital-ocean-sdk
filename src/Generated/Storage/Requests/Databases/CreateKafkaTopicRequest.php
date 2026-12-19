<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateKafkaTopicRequest extends Fields
{
    public function __construct(
        public string $name,
        public int|Omitted $replicationFactor = Omitted::Value,
        public int|Omitted $partitionCount = Omitted::Value,
        public KafkaTopicConfig|Omitted $config = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'replication_factor' => $this->replicationFactor,
            'partition_count' => $this->partitionCount,
            'config' => $this->config,
        ];
    }
}
