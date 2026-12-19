<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UpdateTriggerRequest extends Fields
{
    /**
     * @param  'active'|'paused'|Omitted  $status
     */
    public function __construct(
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $status = Omitted::Value,
        public string|Omitted $promptTemplate = Omitted::Value,
        public TriggerOutputWrite|Omitted $output = Omitted::Value,
        public string|Omitted $sessionTemplate = Omitted::Value,
        public string|Omitted $boundSessionId = Omitted::Value,
        public CreateCronConfig|Omitted $cron = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'status' => $this->status,
            'prompt_template' => $this->promptTemplate,
            'output' => $this->output,
            'session_template' => $this->sessionTemplate,
            'bound_session_id' => $this->boundSessionId,
            'cron' => $this->cron,
        ];
    }
}
