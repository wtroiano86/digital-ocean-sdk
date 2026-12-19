<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ClusterlintRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $includeGroups
     * @param  list<string>|Omitted  $includeChecks
     * @param  list<string>|Omitted  $excludeGroups
     * @param  list<string>|Omitted  $excludeChecks
     */
    public function __construct(
        public array|Omitted $includeGroups = Omitted::Value,
        public array|Omitted $includeChecks = Omitted::Value,
        public array|Omitted $excludeGroups = Omitted::Value,
        public array|Omitted $excludeChecks = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'include_groups' => $this->includeGroups,
            'include_checks' => $this->includeChecks,
            'exclude_groups' => $this->excludeGroups,
            'exclude_checks' => $this->excludeChecks,
        ];
    }
}
