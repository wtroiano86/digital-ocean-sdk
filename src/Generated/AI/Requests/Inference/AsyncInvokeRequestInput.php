<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Inference;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AsyncInvokeRequestInput extends Fields
{
    public function __construct(
        public string|Omitted $prompt = Omitted::Value,
        public string|Omitted $text = Omitted::Value,
        public string|null|Omitted $outputFormat = Omitted::Value,
        public int|null|Omitted $numInferenceSteps = Omitted::Value,
        public float|null|Omitted $guidanceScale = Omitted::Value,
        public int|null|Omitted $numImages = Omitted::Value,
        public bool|null|Omitted $enableSafetyChecker = Omitted::Value,
        public int|null|Omitted $secondsTotal = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'prompt' => $this->prompt,
            'text' => $this->text,
            'output_format' => $this->outputFormat,
            'num_inference_steps' => $this->numInferenceSteps,
            'guidance_scale' => $this->guidanceScale,
            'num_images' => $this->numImages,
            'enable_safety_checker' => $this->enableSafetyChecker,
            'seconds_total' => $this->secondsTotal,
        ];
    }
}
