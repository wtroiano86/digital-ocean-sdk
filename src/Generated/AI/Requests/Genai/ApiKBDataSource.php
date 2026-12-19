<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiKBDataSource extends Fields
{
    /**
     * @param  'CHUNKING_ALGORITHM_UNKNOWN'|'CHUNKING_ALGORITHM_SECTION_BASED'|'CHUNKING_ALGORITHM_HIERARCHICAL'|'CHUNKING_ALGORITHM_SEMANTIC'|'CHUNKING_ALGORITHM_FIXED_LENGTH'|Omitted  $chunkingAlgorithm
     */
    public function __construct(
        public ApiAWSDataSource|Omitted $awsDataSource = Omitted::Value,
        public string|Omitted $bucketName = Omitted::Value,
        public string|Omitted $bucketRegion = Omitted::Value,
        public string|Omitted $chunkingAlgorithm = Omitted::Value,
        public ApiChunkingOptions|Omitted $chunkingOptions = Omitted::Value,
        public ApiDropboxDataSource|Omitted $dropboxDataSource = Omitted::Value,
        public ApiFileUploadDataSource|Omitted $fileUploadDataSource = Omitted::Value,
        public ApiGoogleDriveDataSource|Omitted $googleDriveDataSource = Omitted::Value,
        public string|Omitted $itemPath = Omitted::Value,
        public ApiSpacesDataSource|Omitted $spacesDataSource = Omitted::Value,
        public ApiWebCrawlerDataSource|Omitted $webCrawlerDataSource = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'aws_data_source' => $this->awsDataSource,
            'bucket_name' => $this->bucketName,
            'bucket_region' => $this->bucketRegion,
            'chunking_algorithm' => $this->chunkingAlgorithm,
            'chunking_options' => $this->chunkingOptions,
            'dropbox_data_source' => $this->dropboxDataSource,
            'file_upload_data_source' => $this->fileUploadDataSource,
            'google_drive_data_source' => $this->googleDriveDataSource,
            'item_path' => $this->itemPath,
            'spaces_data_source' => $this->spacesDataSource,
            'web_crawler_data_source' => $this->webCrawlerDataSource,
        ];
    }
}
