<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppIngressSpec extends Fields
{
    /**
     * @param  list<AppIngressSpecRule>|Omitted  $rules
     */
    public function __construct(
        public array|Omitted $rules = Omitted::Value,
        public string|Omitted $customErrorPageUrl = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'rules' => $this->rules,
            'custom_error_page_url' => $this->customErrorPageUrl,
        ];
    }
}
