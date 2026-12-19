<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AccessPointRequest extends Fields
{
    public function __construct(
        public string $name,
        public string $path,
        public AccessPolicy $accessPolicy,
        public string $vpcId,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'path' => $this->path,
            'access_policy' => $this->accessPolicy,
            'vpc_id' => $this->vpcId,
        ];
    }
}
