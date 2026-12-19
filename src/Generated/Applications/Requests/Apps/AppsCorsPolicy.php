<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsCorsPolicy extends Fields
{
    /**
     * @param  list<AppsStringMatch>|Omitted  $allowOrigins
     * @param  list<string>|Omitted  $allowMethods
     * @param  list<string>|Omitted  $allowHeaders
     * @param  list<string>|Omitted  $exposeHeaders
     */
    public function __construct(
        public array|Omitted $allowOrigins = Omitted::Value,
        public array|Omitted $allowMethods = Omitted::Value,
        public array|Omitted $allowHeaders = Omitted::Value,
        public array|Omitted $exposeHeaders = Omitted::Value,
        public string|Omitted $maxAge = Omitted::Value,
        public bool|Omitted $allowCredentials = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'allow_origins' => $this->allowOrigins,
            'allow_methods' => $this->allowMethods,
            'allow_headers' => $this->allowHeaders,
            'expose_headers' => $this->exposeHeaders,
            'max_age' => $this->maxAge,
            'allow_credentials' => $this->allowCredentials,
        ];
    }
}
