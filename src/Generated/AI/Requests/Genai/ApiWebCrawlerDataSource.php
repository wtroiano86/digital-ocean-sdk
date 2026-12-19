<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiWebCrawlerDataSource extends Fields
{
    /**
     * @param  'UNKNOWN'|'SCOPED'|'PATH'|'DOMAIN'|'SUBDOMAINS'|'SITEMAP'|Omitted  $crawlingOption
     * @param  list<string>|Omitted  $excludeTags
     */
    public function __construct(
        public string|Omitted $baseUrl = Omitted::Value,
        public string|Omitted $crawlingOption = Omitted::Value,
        public bool|Omitted $embedMedia = Omitted::Value,
        public array|Omitted $excludeTags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'base_url' => $this->baseUrl,
            'crawling_option' => $this->crawlingOption,
            'embed_media' => $this->embedMedia,
            'exclude_tags' => $this->excludeTags,
        ];
    }
}
