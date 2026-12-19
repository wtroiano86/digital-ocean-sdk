<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateSessionWorkspacePartUploadUrlsRequest extends Fields
{
    /**
     * @param  list<int>  $partNumbers
     */
    public function __construct(
        public array $partNumbers,
    ) {}

    public function fields(): array
    {
        return [
            'part_numbers' => $this->partNumbers,
        ];
    }
}
