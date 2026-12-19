<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiModelRouterTaskPolicy extends Fields
{
    /**
     * @param  list<string>|Omitted  $models
     */
    public function __construct(
        public ApiModelRouterTaskDetails|Omitted $customTask = Omitted::Value,
        public array|Omitted $models = Omitted::Value,
        public ApiModelRouterSelectionPolicy|Omitted $selectionPolicy = Omitted::Value,
        public string|Omitted $taskSlug = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'custom_task' => $this->customTask,
            'models' => $this->models,
            'selection_policy' => $this->selectionPolicy,
            'task_slug' => $this->taskSlug,
        ];
    }
}
