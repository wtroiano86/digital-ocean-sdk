<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateCustomModelMetadataInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $inputModalities
     * @param  list<string>|Omitted  $outputModalities
     */
    public function __construct(
        public string|Omitted $description = Omitted::Value,
        public array|Omitted $inputModalities = Omitted::Value,
        public string|Omitted $license = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $outputModalities = Omitted::Value,
        public string|Omitted $parameters = Omitted::Value,
        public CustomModelTags|Omitted $tags = Omitted::Value,
        public string|Omitted $uuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'description' => $this->description,
            'input_modalities' => $this->inputModalities,
            'license' => $this->license,
            'name' => $this->name,
            'output_modalities' => $this->outputModalities,
            'parameters' => $this->parameters,
            'tags' => $this->tags,
            'uuid' => $this->uuid,
        ];
    }
}
