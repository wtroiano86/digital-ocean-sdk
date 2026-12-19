<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Genai;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ApiUpdateAgentInputPublic extends Fields
{
    /**
     * @param  list<string>|Omitted  $allowedDomains
     * @param  list<ApiMcpServer>|Omitted  $mcpServers
     * @param  'RETRIEVAL_METHOD_UNKNOWN'|'RETRIEVAL_METHOD_REWRITE'|'RETRIEVAL_METHOD_STEP_BACK'|'RETRIEVAL_METHOD_SUB_QUERIES'|'RETRIEVAL_METHOD_NONE'|Omitted  $retrievalMethod
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public bool|Omitted $agentLogInsightsEnabled = Omitted::Value,
        public array|Omitted $allowedDomains = Omitted::Value,
        public string|Omitted $anthropicKeyUuid = Omitted::Value,
        public bool|Omitted $clearMcpServers = Omitted::Value,
        public bool|Omitted $conversationLogsEnabled = Omitted::Value,
        public string|Omitted $description = Omitted::Value,
        public string|Omitted $instruction = Omitted::Value,
        public int|Omitted $k = Omitted::Value,
        public int|Omitted $maxTokens = Omitted::Value,
        public array|Omitted $mcpServers = Omitted::Value,
        public string|Omitted $modelProviderKeyUuid = Omitted::Value,
        public string|Omitted $modelRouterUuid = Omitted::Value,
        public string|Omitted $modelUuid = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $openAiKeyUuid = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public bool|Omitted $provideCitations = Omitted::Value,
        public string|Omitted $reasoningEffort = Omitted::Value,
        public string|Omitted $retrievalMethod = Omitted::Value,
        public string|Omitted $routerPresetSlug = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
        public float|Omitted $temperature = Omitted::Value,
        public int|Omitted $thinkingTokenBudget = Omitted::Value,
        public float|Omitted $topP = Omitted::Value,
        public string|Omitted $uuid = Omitted::Value,
        public bool|Omitted $webFetchEnabled = Omitted::Value,
        public bool|Omitted $webSearchEnabled = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'agent_log_insights_enabled' => $this->agentLogInsightsEnabled,
            'allowed_domains' => $this->allowedDomains,
            'anthropic_key_uuid' => $this->anthropicKeyUuid,
            'clear_mcp_servers' => $this->clearMcpServers,
            'conversation_logs_enabled' => $this->conversationLogsEnabled,
            'description' => $this->description,
            'instruction' => $this->instruction,
            'k' => $this->k,
            'max_tokens' => $this->maxTokens,
            'mcp_servers' => $this->mcpServers,
            'model_provider_key_uuid' => $this->modelProviderKeyUuid,
            'model_router_uuid' => $this->modelRouterUuid,
            'model_uuid' => $this->modelUuid,
            'name' => $this->name,
            'open_ai_key_uuid' => $this->openAiKeyUuid,
            'project_id' => $this->projectId,
            'provide_citations' => $this->provideCitations,
            'reasoning_effort' => $this->reasoningEffort,
            'retrieval_method' => $this->retrievalMethod,
            'router_preset_slug' => $this->routerPresetSlug,
            'tags' => $this->tags,
            'temperature' => $this->temperature,
            'thinking_token_budget' => $this->thinkingTokenBudget,
            'top_p' => $this->topP,
            'uuid' => $this->uuid,
            'web_fetch_enabled' => $this->webFetchEnabled,
            'web_search_enabled' => $this->webSearchEnabled,
        ];
    }
}
