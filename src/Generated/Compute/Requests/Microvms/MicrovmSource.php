<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmSource extends Fields
{
    public function __construct(
        public string|Omitted $ociRef = Omitted::Value,
        public MicrovmSourceRegistryCredential|Omitted $registryCredential = Omitted::Value,
        public string|Omitted $checkpointId = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'oci_ref' => $this->ociRef,
            'registry_credential' => $this->registryCredential,
            'checkpoint_id' => $this->checkpointId,
        ];
    }
}
