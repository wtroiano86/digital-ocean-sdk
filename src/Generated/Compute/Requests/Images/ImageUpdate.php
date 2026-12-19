<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Images;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ImageUpdate extends Fields
{
    /**
     * @param  'Arch Linux'|'CentOS'|'CoreOS'|'Debian'|'Fedora'|'Fedora Atomic'|'FreeBSD'|'Gentoo'|'openSUSE'|'RancherOS'|'Rocky Linux'|'Ubuntu'|'Unknown'|Omitted  $distribution
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $distribution = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'distribution' => $this->distribution,
            'description' => $this->description,
        ];
    }
}
