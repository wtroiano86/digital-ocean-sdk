<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppRouteSpec extends Fields
{
    public function __construct(
        public string|Omitted $path = Omitted::Value,
        public bool|Omitted $preservePathPrefix = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'path' => $this->path,
            'preserve_path_prefix' => $this->preservePathPrefix,
        ];
    }
}
