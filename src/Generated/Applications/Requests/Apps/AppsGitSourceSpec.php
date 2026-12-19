<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsGitSourceSpec extends Fields
{
    public function __construct(
        public string|Omitted $branch = Omitted::Value,
        public string|Omitted $repoCloneUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'branch' => $this->branch,
            'repo_clone_url' => $this->repoCloneUrl,
        ];
    }
}
