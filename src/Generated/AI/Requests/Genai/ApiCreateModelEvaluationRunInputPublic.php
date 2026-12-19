<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateModelEvaluationRunInputPublic extends Fields
{
    /**
     * @param  'CANDIDATE_MODEL_SOURCE_SERVERLESS'|'CANDIDATE_MODEL_SOURCE_DEDICATED'|'CANDIDATE_MODEL_SOURCE_ROUTER'|'CANDIDATE_MODEL_SOURCE_AGENT'|Omitted  $candidateModelSource
     * @param  list<string>|Omitted  $metricUuids
     * @param  list<'PRESET_SAVE_SECTION_UNSPECIFIED'|'PRESET_SAVE_SECTION_CANDIDATE'|'PRESET_SAVE_SECTION_METRICS'|'PRESET_SAVE_SECTION_JUDGE'|'PRESET_SAVE_SECTION_DATASET'|'PRESET_SAVE_SECTION_SYSTEM_PROMPT'>|Omitted  $presetSaveSections
     */
    public function __construct(
        public ApiCandidateInferenceConfig|Omitted $candidateInferenceConfig = Omitted::Value,
        public string|Omitted $candidateModelName = Omitted::Value,
        public string|Omitted $candidateModelSource = Omitted::Value,
        public string|Omitted $candidateModelUuid = Omitted::Value,
        public string|Omitted $datasetUuid = Omitted::Value,
        public int|Omitted $epochs = Omitted::Value,
        public string|Omitted $evalPresetUuid = Omitted::Value,
        public string|Omitted $judgeModelUuid = Omitted::Value,
        public array|Omitted $metricUuids = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $presetName = Omitted::Value,
        public array|Omitted $presetSaveSections = Omitted::Value,
        public bool|Omitted $saveAsPreset = Omitted::Value,
        public string|Omitted $source = Omitted::Value,
        public ApiStarMetric|Omitted $starMetric = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'candidate_inference_config' => $this->candidateInferenceConfig,
            'candidate_model_name' => $this->candidateModelName,
            'candidate_model_source' => $this->candidateModelSource,
            'candidate_model_uuid' => $this->candidateModelUuid,
            'dataset_uuid' => $this->datasetUuid,
            'epochs' => $this->epochs,
            'eval_preset_uuid' => $this->evalPresetUuid,
            'judge_model_uuid' => $this->judgeModelUuid,
            'metric_uuids' => $this->metricUuids,
            'name' => $this->name,
            'preset_name' => $this->presetName,
            'preset_save_sections' => $this->presetSaveSections,
            'save_as_preset' => $this->saveAsPreset,
            'source' => $this->source,
            'star_metric' => $this->starMetric,
        ];
    }
}
