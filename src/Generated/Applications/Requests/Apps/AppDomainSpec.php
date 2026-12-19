<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppDomainSpec extends Fields
{
    /**
     * @param  'UNSPECIFIED'|'DEFAULT'|'PRIMARY'|'ALIAS'|Omitted  $type
     * @param  '1.2'|'1.3'|Omitted  $minimumTlsVersion
     */
    public function __construct(
        public string $domain,
        public string|Omitted $type = Omitted::Value,
        public bool|Omitted $wildcard = Omitted::Value,
        public string|Omitted $zone = Omitted::Value,
        public string|Omitted $minimumTlsVersion = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'domain' => $this->domain,
            'type' => $this->type,
            'wildcard' => $this->wildcard,
            'zone' => $this->zone,
            'minimum_tls_version' => $this->minimumTlsVersion,
        ];
    }
}
