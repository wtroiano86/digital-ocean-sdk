<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Certificates;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CertificateRequestCustom extends Fields
{
    /**
     * @param  'custom'|'lets_encrypt'|Omitted  $type
     */
    public function __construct(
        public string $name,
        public string $privateKey,
        public string $leafCertificate,
        public string|Omitted $type = Omitted::Value,
        public string|Omitted $certificateChain = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'private_key' => $this->privateKey,
            'leaf_certificate' => $this->leafCertificate,
            'type' => $this->type,
            'certificate_chain' => $this->certificateChain,
        ];
    }
}
