<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppLogDestinationDefinition extends Fields
{
    public function __construct(
        public string $name,
        public AppLogDestinationPapertrailSpec|Omitted $papertrail = Omitted::Value,
        public AppLogDestinationDatadogSpec|Omitted $datadog = Omitted::Value,
        public AppLogDestinationLogtailSpec|Omitted $logtail = Omitted::Value,
        public AppLogDestinationOpenSearchSpec|Omitted $openSearch = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'papertrail' => $this->papertrail,
            'datadog' => $this->datadog,
            'logtail' => $this->logtail,
            'open_search' => $this->openSearch,
        ];
    }
}
