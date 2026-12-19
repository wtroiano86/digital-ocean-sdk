<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\ImageActions;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class ImageActionBase extends Fields
{
    /**
     * @param  'convert'|'transfer'  $type
     */
    public function __construct(
        public string $type,
    ) {}

    public function fields(): array
    {
        return [
            'type' => $this->type,
        ];
    }
}
