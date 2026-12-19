<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\VpcPeerings;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class CreateRequest extends Fields
{
    /**
     * @param  list<string>  $vpcIds
     */
    public function __construct(
        public string $name,
        public array $vpcIds,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'vpc_ids' => $this->vpcIds,
        ];
    }
}
