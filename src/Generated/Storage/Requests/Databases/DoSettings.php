<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class DoSettings extends Fields
{
    /**
     * @param  list<string>|Omitted  $serviceCnames
     */
    public function __construct(
        public array|Omitted $serviceCnames = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'service_cnames' => $this->serviceCnames,
        ];
    }
}
