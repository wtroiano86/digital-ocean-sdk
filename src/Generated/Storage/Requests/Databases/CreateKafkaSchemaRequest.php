<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateKafkaSchemaRequest extends Fields
{
    /**
     * @param  'AVRO'|'JSON'|'PROTOBUF'  $schemaType
     */
    public function __construct(
        public string $subjectName,
        public string $schemaType,
        public string $schema,
    ) {}

    public function fields(): array
    {
        return [
            'subject_name' => $this->subjectName,
            'schema_type' => $this->schemaType,
            'schema' => $this->schema,
        ];
    }
}
