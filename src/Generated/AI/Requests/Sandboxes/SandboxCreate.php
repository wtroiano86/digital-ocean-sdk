<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxCreate extends Fields
{
    /**
     * @param  list<int>|Omitted  $ingressPorts
     * @param  list<SandboxMount>|Omitted  $mounts
     */
    public function __construct(
        public string $template,
        public string $sizeSlug,
        public bool|Omitted $allowInternetAccess = Omitted::Value,
        public stdClass|Omitted $envVars = Omitted::Value,
        public string|Omitted $restoreFromSnapshotId = Omitted::Value,
        public SandboxNetwork|Omitted $network = Omitted::Value,
        public string|Omitted $workspaceId = Omitted::Value,
        public array|Omitted $ingressPorts = Omitted::Value,
        public array|Omitted $mounts = Omitted::Value,
        public SandboxAgent|Omitted $agent = Omitted::Value,
        public int|Omitted $maxTimeoutSeconds = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'template' => $this->template,
            'size_slug' => $this->sizeSlug,
            'allow_internet_access' => $this->allowInternetAccess,
            'env_vars' => $this->envVars,
            'restore_from_snapshot_id' => $this->restoreFromSnapshotId,
            'network' => $this->network,
            'workspace_id' => $this->workspaceId,
            'ingress_ports' => $this->ingressPorts,
            'mounts' => $this->mounts,
            'agent' => $this->agent,
            'max_timeout_seconds' => $this->maxTimeoutSeconds,
        ];
    }
}
