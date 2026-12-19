<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Cdn;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class PurgeCache extends Fields
{
    /**
     * @param  list<string>  $files
     */
    public function __construct(
        public array $files,
    ) {}

    public function fields(): array
    {
        return [
            'files' => $this->files,
        ];
    }
}
