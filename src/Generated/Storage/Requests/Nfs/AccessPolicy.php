<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Nfs;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AccessPolicy extends Fields
{
    /**
     * @param  list<'NFS4'|'NFS'>  $protocols
     * @param  'NO_SQUASH'|'ROOT_SQUASH'|'ALL_SQUASH'  $squashConfig
     */
    public function __construct(
        public int $anonuid,
        public int $anongid,
        public array $protocols,
        public string $squashConfig,
        public bool $identityEnforcementEnabled,
    ) {}

    public function fields(): array
    {
        return [
            'anonuid' => $this->anonuid,
            'anongid' => $this->anongid,
            'protocols' => $this->protocols,
            'squash_config' => $this->squashConfig,
            'identity_enforcement_enabled' => $this->identityEnforcementEnabled,
        ];
    }
}
