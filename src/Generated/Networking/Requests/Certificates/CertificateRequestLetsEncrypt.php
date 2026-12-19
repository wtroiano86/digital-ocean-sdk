<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Certificates;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CertificateRequestLetsEncrypt extends Fields
{
    /**
     * @param  list<string>  $dnsNames
     * @param  'custom'|'lets_encrypt'|Omitted  $type
     */
    public function __construct(
        public string $name,
        public array $dnsNames,
        public string|Omitted $type = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'dns_names' => $this->dnsNames,
            'type' => $this->type,
        ];
    }
}
