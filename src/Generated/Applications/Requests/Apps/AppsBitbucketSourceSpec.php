<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsBitbucketSourceSpec extends Fields
{
    public function __construct(
        public string|Omitted $branch = Omitted::Value,
        public bool|Omitted $deployOnPush = Omitted::Value,
        public string|Omitted $repo = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'branch' => $this->branch,
            'deploy_on_push' => $this->deployOnPush,
            'repo' => $this->repo,
        ];
    }
}
