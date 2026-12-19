<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmEgressPolicyCredentialsItem extends Fields
{
    /**
     * @param  'bearer'|'raw'|Omitted  $scheme
     */
    public function __construct(
        public string $host,
        public string $secret,
        public string|Omitted $pathPrefix = Omitted::Value,
        public string|Omitted $scheme = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'host' => $this->host,
            'secret' => $this->secret,
            'path_prefix' => $this->pathPrefix,
            'scheme' => $this->scheme,
        ];
    }
}
