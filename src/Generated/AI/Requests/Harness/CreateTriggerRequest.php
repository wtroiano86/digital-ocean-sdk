<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Harness;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateTriggerRequest extends Fields
{
    /**
     * @param  'webhook'|'cron'  $kind
     * @param  'fresh'|'reuse'  $sessionMode
     */
    public function __construct(
        public string $kind,
        public string $name,
        public string $sessionMode,
        public string $promptTemplate,
        public TriggerOutputWrite $output,
        public string|Omitted $sessionTemplate = Omitted::Value,
        public string|Omitted $boundSessionId = Omitted::Value,
        public CreateWebhookConfig|Omitted $webhook = Omitted::Value,
        public CreateCronConfig|Omitted $cron = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'kind' => $this->kind,
            'name' => $this->name,
            'session_mode' => $this->sessionMode,
            'prompt_template' => $this->promptTemplate,
            'output' => $this->output,
            'session_template' => $this->sessionTemplate,
            'bound_session_id' => $this->boundSessionId,
            'webhook' => $this->webhook,
            'cron' => $this->cron,
        ];
    }
}
