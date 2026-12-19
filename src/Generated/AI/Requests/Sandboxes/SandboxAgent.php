<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Sandboxes;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SandboxAgent extends Fields
{
    /**
     * @param  list<SandboxAgentSkill>|Omitted  $skills
     * @param  list<SandboxAgentTool>|Omitted  $tools
     */
    public function __construct(
        public string $harness,
        public string|Omitted $model = Omitted::Value,
        public SandboxAgentPermissions|Omitted $permissions = Omitted::Value,
        public stdClass|Omitted $secrets = Omitted::Value,
        public SandboxAgentFramework|Omitted $framework = Omitted::Value,
        public SandboxAgentInputs|Omitted $inputs = Omitted::Value,
        public stdClass|Omitted $runtimeConfig = Omitted::Value,
        public string|Omitted $openaiSessionId = Omitted::Value,
        public string|Omitted $systemPrompt = Omitted::Value,
        public array|Omitted $skills = Omitted::Value,
        public array|Omitted $tools = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'harness' => $this->harness,
            'model' => $this->model,
            'permissions' => $this->permissions,
            'secrets' => $this->secrets,
            'framework' => $this->framework,
            'inputs' => $this->inputs,
            'runtime_config' => $this->runtimeConfig,
            'openai_session_id' => $this->openaiSessionId,
            'system_prompt' => $this->systemPrompt,
            'skills' => $this->skills,
            'tools' => $this->tools,
        ];
    }
}
