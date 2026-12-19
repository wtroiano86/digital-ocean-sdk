<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateEvaluationDatasetInputPublic extends Fields
{
    /**
     * @param  'EVALUATION_DATASET_PARADIGM_SINGLE_TURN'|'EVALUATION_DATASET_PARADIGM_MULTI_TURN'|'EVALUATION_DATASET_PARADIGM_CODING'|'EVALUATION_DATASET_PARADIGM_N_PLUS_1'|Omitted  $datasetParadigm
     * @param  'EVALUATION_DATASET_TYPE_UNKNOWN'|'EVALUATION_DATASET_TYPE_MODEL'|Omitted  $datasetType
     */
    public function __construct(
        public string|Omitted $datasetParadigm = Omitted::Value,
        public string|Omitted $datasetType = Omitted::Value,
        public ApiFileUploadDataSource|Omitted $fileUploadDataset = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'dataset_paradigm' => $this->datasetParadigm,
            'dataset_type' => $this->datasetType,
            'file_upload_dataset' => $this->fileUploadDataset,
            'name' => $this->name,
        ];
    }
}
