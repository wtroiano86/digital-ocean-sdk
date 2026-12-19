<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\OneClicks;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class OneClicksCreate extends Fields
{
    /**
     * @param  list<string>  $addonSlugs
     */
    public function __construct(
        public array $addonSlugs,
        public string $clusterUuid,
    ) {}

    public function fields(): array
    {
        return [
            'addon_slugs' => $this->addonSlugs,
            'cluster_uuid' => $this->clusterUuid,
        ];
    }
}
