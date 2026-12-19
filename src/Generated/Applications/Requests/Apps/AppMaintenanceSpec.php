<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppMaintenanceSpec extends Fields
{
    public function __construct(
        public bool|Omitted $enabled = Omitted::Value,
        public bool|Omitted $archive = Omitted::Value,
        public string|Omitted $offlinePageUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'enabled' => $this->enabled,
            'archive' => $this->archive,
            'offline_page_url' => $this->offlinePageUrl,
        ];
    }
}
