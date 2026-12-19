<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiAWSDataSource extends Fields
{
    public function __construct(
        public string|Omitted $bucketName = Omitted::Value,
        public string|Omitted $itemPath = Omitted::Value,
        public string|Omitted $keyId = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public string|Omitted $secretKey = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'bucket_name' => $this->bucketName,
            'item_path' => $this->itemPath,
            'key_id' => $this->keyId,
            'region' => $this->region,
            'secret_key' => $this->secretKey,
        ];
    }
}
