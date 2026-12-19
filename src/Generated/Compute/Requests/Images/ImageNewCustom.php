<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Images;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ImageNewCustom extends Fields
{
    /**
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'  $region
     * @param  'Arch Linux'|'CentOS'|'CoreOS'|'Debian'|'Fedora'|'Fedora Atomic'|'FreeBSD'|'Gentoo'|'openSUSE'|'RancherOS'|'Rocky Linux'|'Ubuntu'|'Unknown'|Omitted  $distribution
     * @param  list<string>|null|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public string $url,
        public string $region,
        public string|Omitted $distribution = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'url' => $this->url,
            'region' => $this->region,
            'distribution' => $this->distribution,
            'description' => $this->description,
            'tags' => $this->tags,
        ];
    }
}
