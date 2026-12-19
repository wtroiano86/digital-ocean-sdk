<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmUpdate extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public MicrovmAutoPause|Omitted $autoPause = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'tags' => $this->tags,
            'auto_pause' => $this->autoPause,
        ];
    }
}
