<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateAgentFunctionInputPublic extends Fields
{
    public function __construct(
        public string|Omitted $agentUuid = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $faasName = Omitted::Value,
        public string|Omitted $faasNamespace = Omitted::Value,
        public string|Omitted $functionName = Omitted::Value,
        public string|Omitted $functionUuid = Omitted::Value,
        public stdClass|Omitted $inputSchema = Omitted::Value,
        public stdClass|Omitted $outputSchema = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_uuid' => $this->agentUuid,
            'description' => $this->description,
            'faas_name' => $this->faasName,
            'faas_namespace' => $this->faasNamespace,
            'function_name' => $this->functionName,
            'function_uuid' => $this->functionUuid,
            'input_schema' => $this->inputSchema,
            'output_schema' => $this->outputSchema,
        ];
    }
}
