<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiCreateAgentInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $knowledgeBaseUuid
     * @param  list<ApiMcpServer>|Omitted  $mcpServers
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string|Omitted $anthropicKeyUuid = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $instruction = Omitted::Value,
        public array|Omitted $knowledgeBaseUuid = Omitted::Value,
        public array|Omitted $mcpServers = Omitted::Value,
        public string|Omitted $modelProviderKeyUuid = Omitted::Value,
        public string|Omitted $modelRouterUuid = Omitted::Value,
        public string|Omitted $modelUuid = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $openAiKeyUuid = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public string|Omitted $reasoningEffort = Omitted::Value,
        public string|Omitted $region = Omitted::Value,
        public string|Omitted $routerPresetSlug = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public int|Omitted $thinkingTokenBudget = Omitted::Value,
        public bool|Omitted $webFetchEnabled = Omitted::Value,
        public bool|Omitted $webSearchEnabled = Omitted::Value,
        public string|Omitted $workspaceUuid = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'anthropic_key_uuid' => $this->anthropicKeyUuid,
            'description' => $this->description,
            'instruction' => $this->instruction,
            'knowledge_base_uuid' => $this->knowledgeBaseUuid,
            'mcp_servers' => $this->mcpServers,
            'model_provider_key_uuid' => $this->modelProviderKeyUuid,
            'model_router_uuid' => $this->modelRouterUuid,
            'model_uuid' => $this->modelUuid,
            'name' => $this->name,
            'open_ai_key_uuid' => $this->openAiKeyUuid,
            'project_id' => $this->projectId,
            'reasoning_effort' => $this->reasoningEffort,
            'region' => $this->region,
            'router_preset_slug' => $this->routerPresetSlug,
            'tags' => $this->tags,
            'thinking_token_budget' => $this->thinkingTokenBudget,
            'web_fetch_enabled' => $this->webFetchEnabled,
            'web_search_enabled' => $this->webSearchEnabled,
            'workspace_uuid' => $this->workspaceUuid,
        ];
    }
}
