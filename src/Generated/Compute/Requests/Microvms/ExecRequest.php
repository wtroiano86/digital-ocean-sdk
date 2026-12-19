<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ExecRequest extends Fields
{
    /**
     * @param  list<string>  $argv
     * @param  'utf-8'|'base64'|Omitted  $outputEncoding
     */
    public function __construct(
        public array $argv,
        public string|Omitted $cwd = Omitted::Value,
        public string|Omitted $outputEncoding = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'argv' => $this->argv,
            'cwd' => $this->cwd,
            'output_encoding' => $this->outputEncoding,
        ];
    }
}
