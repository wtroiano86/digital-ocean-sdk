<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgentFramework extends Fields
{
    public function __construct(
        public string $repo,
        public string $repoSha,
        public string|Omitted $subdir = Omitted::Value,
        public string|Omitted $object = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'repo' => $this->repo,
            'repo_sha' => $this->repoSha,
            'subdir' => $this->subdir,
            'object' => $this->object,
        ];
    }
}
