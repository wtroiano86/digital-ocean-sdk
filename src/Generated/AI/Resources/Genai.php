<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Genai\ApiCancelKnowledgeBaseIndexingJobInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCancelModelEvaluationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCancelSimulationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateAgentAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateAgentInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateAnthropicAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateCustomEvaluationMetricInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateDataSourceFileUploadPresignedUrlsInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateEvaluationDatasetInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateEvaluationTestCaseInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateKnowledgeBaseDataSourceInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateKnowledgeBaseInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateModelAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateModelEvalDatasetUploadPresignedUrlsInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateModelEvaluationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateModelRouterInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateOpenAIAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateScenarioSetFromLibraryInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateScenarioSetInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateScenarioSetUploadPresignedUrlsInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateScheduledIndexingInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateSimulationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiCreateWorkspaceInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiDropboxOauth2GetTokensInput;
use WTroiano\DigitalOcean\Requests\Genai\ApiDuplicateScenarioSetInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiGenerateScenarioSetInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiImportCustomModelInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiLinkAgentFunctionInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiLinkAgentGuardrailsInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiLinkAgentInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiMoveAgentsToWorkspaceInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiRollbackToAgentVersionInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiRunEvaluationTestCaseInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiStartKnowledgeBaseIndexingJobInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateAgentAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateAgentDeploymentVisibilityInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateAgentFunctionInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateAgentInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateAnthropicAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateCustomEvaluationMetricInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateCustomModelMetadataInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateEvaluationTestCaseInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateKnowledgeBaseDataSourceInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateKnowledgeBaseInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateLinkedAgentInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateModelAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateModelEvaluationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateModelRouterInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateOpenAIAPIKeyInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateScenarioSetInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateSimulationRunInputPublic;
use WTroiano\DigitalOcean\Requests\Genai\ApiUpdateWorkspaceInputPublic;

final readonly class Genai
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/gen-ai/agents
     *
     * @return Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgents(
        ?bool $onlyDeployed = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents',
            ['only_deployed' => $onlyDeployed, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agents',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function createAgent(
        ApiCreateAgentInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_agent',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/agents/{agent_uuid}/api_keys
     *
     * @return Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgentApiKeys(
        string $agentUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/api_keys',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agent_api_keys',
            ['agent_uuid' => $agentUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{agent_uuid}/api_keys
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function createAgentApiKey(
        string $agentUuid,
        ApiCreateAgentAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/api_keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_agent_api_key',
            ['agent_uuid' => $agentUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function deleteAgentApiKey(
        string $agentUuid,
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/api_keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_agent_api_key',
            ['agent_uuid' => $agentUuid, 'api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function updateAgentApiKey(
        string $agentUuid,
        string $apiKeyUuid,
        ApiUpdateAgentAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/api_keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_agent_api_key',
            ['agent_uuid' => $agentUuid, 'api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}/regenerate
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function regenerateAgentApiKey(
        string $agentUuid,
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/api_keys/'.Transport::segment($apiKeyUuid).'/regenerate',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_regenerate_agent_api_key',
            ['agent_uuid' => $agentUuid, 'api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{agent_uuid}/functions
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function attachAgentFunction(
        string $agentUuid,
        ApiLinkAgentFunctionInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/functions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_attach_agent_function',
            ['agent_uuid' => $agentUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{agent_uuid}/functions/{function_uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function detachAgentFunction(
        string $agentUuid,
        string $functionUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/functions/'.Transport::segment($functionUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_detach_agent_function',
            ['agent_uuid' => $agentUuid, 'function_uuid' => $functionUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{agent_uuid}/functions/{function_uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function updateAgentFunction(
        string $agentUuid,
        string $functionUuid,
        ApiUpdateAgentFunctionInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/functions/'.Transport::segment($functionUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_agent_function',
            ['agent_uuid' => $agentUuid, 'function_uuid' => $functionUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{agent_uuid}/guardrails
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function attachAgentGuardrails(
        string $agentUuid,
        ApiLinkAgentGuardrailsInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/guardrails',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_attach_agent_guardrails',
            ['agent_uuid' => $agentUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{agent_uuid}/guardrails/{guardrail_uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function detachAgentGuardrail(
        string $agentUuid,
        string $guardrailUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/guardrails/'.Transport::segment($guardrailUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_detach_agent_guardrail',
            ['agent_uuid' => $agentUuid, 'guardrail_uuid' => $guardrailUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{agent_uuid}/knowledge_bases
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function attachKnowledgeBases(
        string $agentUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/knowledge_bases',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_attach_knowledge_bases',
            ['agent_uuid' => $agentUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{agent_uuid}/knowledge_bases/{knowledge_base_uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function detachKnowledgeBase(
        string $agentUuid,
        string $knowledgeBaseUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/knowledge_bases/'.Transport::segment($knowledgeBaseUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_detach_knowledge_base',
            ['agent_uuid' => $agentUuid, 'knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{agent_uuid}/knowledge_bases/{knowledge_base_uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function attachKnowledgeBase(
        string $agentUuid,
        string $knowledgeBaseUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($agentUuid).'/knowledge_bases/'.Transport::segment($knowledgeBaseUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_attach_knowledge_base',
            ['agent_uuid' => $agentUuid, 'knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}
     *
     * @return Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string}>
     */
    public function detachAgent(
        string $parentAgentUuid,
        string $childAgentUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($parentAgentUuid).'/child_agents/'.Transport::segment($childAgentUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_detach_agent',
            ['parent_agent_uuid' => $parentAgentUuid, 'child_agent_uuid' => $childAgentUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}
     *
     * @return Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string}>
     */
    public function attachAgent(
        string $parentAgentUuid,
        string $childAgentUuid,
        ApiLinkAgentInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($parentAgentUuid).'/child_agents/'.Transport::segment($childAgentUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_attach_agent',
            ['parent_agent_uuid' => $parentAgentUuid, 'child_agent_uuid' => $childAgentUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}
     *
     * @return Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string, 'rollback'?: bool, 'uuid'?: string}>
     */
    public function updateAttachedAgent(
        string $parentAgentUuid,
        string $childAgentUuid,
        ApiUpdateLinkedAgentInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'child_agent_uuid'?: string, 'parent_agent_uuid'?: string, 'rollback'?: bool, 'uuid'?: string}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($parentAgentUuid).'/child_agents/'.Transport::segment($childAgentUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_attached_agent',
            ['parent_agent_uuid' => $parentAgentUuid, 'child_agent_uuid' => $childAgentUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/agents/{uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function deleteAgent(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_agent',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/agents/{uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function getAgent(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_agent',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{uuid}
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function updateAgent(
        string $uuid,
        ApiUpdateAgentInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_agent',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/agents/{uuid}/child_agents
     *
     * @return Response<array{'children'?: list<array<string, mixed>>}>
     */
    public function getAgentChildren(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'children'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid).'/child_agents',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_agent_children',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{uuid}/deployment_visibility
     *
     * @return Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}>
     */
    public function updateAgentDeploymentVisibility(
        string $uuid,
        ApiUpdateAgentDeploymentVisibilityInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: array{'anthropic_api_key'?: array<string, mixed>, 'api_key_infos'?: list<array<string, mixed>>, 'api_keys'?: list<array<string, mixed>>, 'chatbot'?: array<string, mixed>, 'chatbot_identifiers'?: list<array<string, mixed>>, 'child_agents'?: list<array<string, mixed>>, 'conversation_logs_enabled'?: bool, 'created_at'?: string, 'deployment'?: array<string, mixed>, 'description'?: string, 'functions'?: list<array<string, mixed>>, 'guardrails'?: list<array<string, mixed>>, 'if_case'?: string, 'instruction'?: string, 'k'?: int, 'knowledge_bases'?: list<array<string, mixed>>, 'logging_config'?: array<string, mixed>, 'max_tokens'?: int, 'mcp_servers'?: list<array<string, mixed>>, 'model'?: array<string, mixed>, 'model_provider_key'?: array<string, mixed>, 'model_router'?: array<string, mixed>, 'name'?: string, 'openai_api_key'?: array<string, mixed>, 'parent_agents'?: list<array<string, mixed>>, 'project_id'?: string, 'provide_citations'?: bool, 'reasoning_effort'?: string, 'region'?: string, 'retrieval_method'?: string, 'route_created_at'?: string, 'route_created_by'?: string, 'route_name'?: string, 'route_uuid'?: string, 'tags'?: list<string>, 'temperature'?: float, 'template'?: array<string, mixed>, 'thinking_token_budget'?: int, 'top_p'?: float, 'updated_at'?: string, 'url'?: string, 'user_id'?: string, 'uuid'?: string, 'version_hash'?: string, 'vpc_egress_ips'?: list<string>, 'vpc_uuid'?: string, 'web_fetch_enabled'?: bool, 'web_search_enabled'?: bool, 'workspace'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid).'/deployment_visibility',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_agent_deployment_visibility',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/agents/{uuid}/usage
     *
     * @return Response<array{'log_insights_usage'?: array{'measurements'?: list<array<string, mixed>>, 'resource_uuid'?: string, 'start'?: string, 'stop'?: string}, 'usage'?: array{'measurements'?: list<array<string, mixed>>, 'resource_uuid'?: string, 'start'?: string, 'stop'?: string}}>
     */
    public function getAgentUsage(
        string $uuid,
        ?string $start = null,
        ?string $stop = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'log_insights_usage'?: array{'measurements'?: list<array<string, mixed>>, 'resource_uuid'?: string, 'start'?: string, 'stop'?: string}, 'usage'?: array{'measurements'?: list<array<string, mixed>>, 'resource_uuid'?: string, 'start'?: string, 'stop'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid).'/usage',
            ['start' => $start, 'stop' => $stop],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_agent_usage',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/agents/{uuid}/versions
     *
     * @return Response<array{'agent_versions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgentVersions(
        string $uuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent_versions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid).'/versions',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agent_versions',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/agents/{uuid}/versions
     *
     * @return Response<array{'audit_header'?: array{'actor_id'?: string, 'actor_ip'?: string, 'actor_uuid'?: string, 'context_urn'?: string, 'origin_application'?: string, 'user_id'?: string, 'user_uuid'?: string}, 'version_hash'?: string}>
     */
    public function rollbackToAgentVersion(
        string $uuid,
        ApiRollbackToAgentVersionInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'audit_header'?: array{'actor_id'?: string, 'actor_ip'?: string, 'actor_uuid'?: string, 'context_urn'?: string, 'origin_application'?: string, 'user_id'?: string, 'user_uuid'?: string}, 'version_hash'?: string}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/agents/'.Transport::segment($uuid).'/versions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_rollback_to_agent_version',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/anthropic/keys
     *
     * @return Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAnthropicApiKeys(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_anthropic_api_keys',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/anthropic/keys
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createAnthropicApiKey(
        ApiCreateAnthropicAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_anthropic_api_key',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/anthropic/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function deleteAnthropicApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_anthropic_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/anthropic/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getAnthropicApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_anthropic_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/anthropic/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateAnthropicApiKey(
        string $apiKeyUuid,
        ApiUpdateAnthropicAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_anthropic_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/anthropic/keys/{uuid}/agents
     *
     * @return Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgentsByAnthropicKey(
        string $uuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/anthropic/keys/'.Transport::segment($uuid).'/agents',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agents_by_anthropic_key',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/custom_evaluation_metrics
     *
     * @return Response<array{'metric'?: array{'associated_presets'?: list<array<string, mixed>>, 'category'?: string, 'custom_eval_config'?: array<string, mixed>, 'description'?: string, 'evaluation_scope'?: string, 'inverted'?: bool, 'is_metric_goal'?: bool, 'metric_name'?: string, 'metric_rank'?: int, 'metric_type'?: string, 'metric_uuid'?: string, 'metric_value_type'?: string, 'range_max'?: float, 'range_min'?: float, 'source'?: string, 'turn_type'?: string}}>
     */
    public function createCustomEvaluationMetric(
        ApiCreateCustomEvaluationMetricInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'metric'?: array{'associated_presets'?: list<array<string, mixed>>, 'category'?: string, 'custom_eval_config'?: array<string, mixed>, 'description'?: string, 'evaluation_scope'?: string, 'inverted'?: bool, 'is_metric_goal'?: bool, 'metric_name'?: string, 'metric_rank'?: int, 'metric_type'?: string, 'metric_uuid'?: string, 'metric_value_type'?: string, 'range_max'?: float, 'range_min'?: float, 'source'?: string, 'turn_type'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_evaluation_metrics',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_custom_evaluation_metric',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/custom_evaluation_metrics/{metric_uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteCustomEvaluationMetric(
        string $metricUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_evaluation_metrics/'.Transport::segment($metricUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_custom_evaluation_metric',
            ['metric_uuid' => $metricUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/custom_evaluation_metrics/{metric_uuid}
     *
     * @return Response<array{'metric'?: array{'associated_presets'?: list<array<string, mixed>>, 'category'?: string, 'custom_eval_config'?: array<string, mixed>, 'description'?: string, 'evaluation_scope'?: string, 'inverted'?: bool, 'is_metric_goal'?: bool, 'metric_name'?: string, 'metric_rank'?: int, 'metric_type'?: string, 'metric_uuid'?: string, 'metric_value_type'?: string, 'range_max'?: float, 'range_min'?: float, 'source'?: string, 'turn_type'?: string}}>
     */
    public function updateCustomEvaluationMetric(
        string $metricUuid,
        ApiUpdateCustomEvaluationMetricInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'metric'?: array{'associated_presets'?: list<array<string, mixed>>, 'category'?: string, 'custom_eval_config'?: array<string, mixed>, 'description'?: string, 'evaluation_scope'?: string, 'inverted'?: bool, 'is_metric_goal'?: bool, 'metric_name'?: string, 'metric_rank'?: int, 'metric_type'?: string, 'metric_uuid'?: string, 'metric_value_type'?: string, 'range_max'?: float, 'range_min'?: float, 'source'?: string, 'turn_type'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_evaluation_metrics/'.Transport::segment($metricUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_custom_evaluation_metric',
            ['metric_uuid' => $metricUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/custom_models
     *
     * @param  'STATUS_UNSPECIFIED'|'STATUS_IMPORTING'|'STATUS_READY'|'STATUS_FAILED'|'STATUS_DELETED'|null  $status
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'max_threshold'?: int, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'models'?: list<array<string, mixed>>}>
     */
    public function listCustomModels(
        ?int $page = null,
        ?int $perPage = null,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'max_threshold'?: int, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'models'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_models',
            ['page' => $page, 'per_page' => $perPage, 'status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_custom_models',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/custom_models/import
     *
     * @return Response<array{'error'?: string, 'import_job'?: array{'bytes_done'?: string, 'bytes_total'?: string, 'completed_at'?: string, 'created_at'?: string, 'error_message'?: string, 'error_step'?: string, 'files_done'?: int, 'files_total'?: int, 'started_at'?: string, 'status'?: string, 'uuid'?: string}, 'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}, 'validation_steps'?: list<array<string, mixed>>}>
     */
    public function importCustomModel(
        ApiImportCustomModelInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'error'?: string, 'import_job'?: array{'bytes_done'?: string, 'bytes_total'?: string, 'completed_at'?: string, 'created_at'?: string, 'error_message'?: string, 'error_step'?: string, 'files_done'?: int, 'files_total'?: int, 'started_at'?: string, 'status'?: string, 'uuid'?: string}, 'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}, 'validation_steps'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_models/import',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_import_custom_model',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/custom_models/{uuid}
     *
     * @return Response<array{'error'?: string, 'status'?: string}>
     */
    public function deleteCustomModel(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'error'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_models/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_custom_model',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/custom_models/{uuid}
     *
     * @return Response<array{'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getCustomModel(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_models/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_custom_model',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/gen-ai/custom_models/{uuid}/metadata
     *
     * @return Response<array{'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateCustomModelMetadata(
        string $uuid,
        ApiUpdateCustomModelMetadataInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model'?: array{'active_deployments'?: list<array<string, mixed>>, 'architecture'?: string, 'config_json'?: array<string, mixed>, 'context_length'?: int, 'cost_estimate_per_month'?: int, 'created_at'?: string, 'description'?: string, 'error_message'?: string, 'file_count'?: int, 'input_modalities'?: list<string>, 'license'?: string, 'name'?: string, 'output_modalities'?: list<string>, 'parameters'?: string, 'source_ref'?: array<string, mixed>, 'source_type'?: string, 'status'?: string, 'storage_region'?: string, 'tags'?: array<string, mixed>, 'team_id'?: string, 'total_size_bytes'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/gen-ai/custom_models/'.Transport::segment($uuid).'/metadata',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_custom_model_metadata',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_datasets
     *
     * @param  'EVALUATION_DATASET_TYPE_UNKNOWN'|'EVALUATION_DATASET_TYPE_MODEL'|null  $datasetType
     * @param  'EVALUATION_DATASET_PARADIGM_SINGLE_TURN'|'EVALUATION_DATASET_PARADIGM_MULTI_TURN'|'EVALUATION_DATASET_PARADIGM_CODING'|'EVALUATION_DATASET_PARADIGM_N_PLUS_1'|null  $datasetParadigm
     * @return Response<array{'evaluation_datasets'?: list<array<string, mixed>>}>
     */
    public function listEvaluationDatasets(
        ?string $datasetType = null,
        ?string $datasetParadigm = null,
        ?bool $hasGroundTruth = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_datasets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_datasets',
            ['dataset_type' => $datasetType, 'dataset_paradigm' => $datasetParadigm, 'has_ground_truth' => $hasGroundTruth],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_evaluation_datasets',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/evaluation_datasets
     *
     * @return Response<array{'evaluation_dataset_uuid'?: string}>
     */
    public function createEvaluationDataset(
        ApiCreateEvaluationDatasetInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_dataset_uuid'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_datasets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_evaluation_dataset',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/evaluation_datasets/file_upload_presigned_urls
     *
     * @return Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}>
     */
    public function createEvaluationDatasetFileUploadPresignedUrls(
        ApiCreateDataSourceFileUploadPresignedUrlsInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_datasets/file_upload_presigned_urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_evaluation_dataset_file_upload_presigned_urls',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/evaluation_datasets/{dataset_uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteEvaluationDataset(
        string $datasetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_datasets/'.Transport::segment($datasetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_evaluation_dataset',
            ['dataset_uuid' => $datasetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_datasets/{dataset_uuid}/download_url
     *
     * @return Response<array{'download_url'?: string, 'expires_at'?: string}>
     */
    public function getEvaluationDatasetDownloadUrl(
        string $datasetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'download_url'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_datasets/'.Transport::segment($datasetUuid).'/download_url',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_evaluation_dataset_download_url',
            ['dataset_uuid' => $datasetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_metrics
     *
     * @return Response<array{'metrics'?: list<array<string, mixed>>}>
     */
    public function listEvaluationMetrics(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'metrics'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_metrics',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_evaluation_metrics',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/evaluation_runs
     *
     * @return Response<array{'evaluation_run_uuids'?: list<string>}>
     */
    public function runEvaluationTestCase(
        ApiRunEvaluationTestCaseInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_run_uuids'?: list<string>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_runs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_run_evaluation_test_case',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}
     *
     * @return Response<array{'evaluation_run'?: array{'agent_deleted'?: bool, 'agent_deployment_name'?: string, 'agent_name'?: string, 'agent_uuid'?: string, 'agent_version_hash'?: string, 'agent_workspace_uuid'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'error_description'?: string, 'evaluation_run_uuid'?: string, 'evaluation_test_case_workspace_uuid'?: string, 'finished_at'?: string, 'pass_status'?: bool, 'queued_at'?: string, 'run_level_metric_results'?: list<array<string, mixed>>, 'run_name'?: string, 'star_metric_result'?: array<string, mixed>, 'started_at'?: string, 'status'?: string, 'test_case_description'?: string, 'test_case_name'?: string, 'test_case_uuid'?: string, 'test_case_version'?: int}}>
     */
    public function getEvaluationRun(
        string $evaluationRunUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_run'?: array{'agent_deleted'?: bool, 'agent_deployment_name'?: string, 'agent_name'?: string, 'agent_uuid'?: string, 'agent_version_hash'?: string, 'agent_workspace_uuid'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'error_description'?: string, 'evaluation_run_uuid'?: string, 'evaluation_test_case_workspace_uuid'?: string, 'finished_at'?: string, 'pass_status'?: bool, 'queued_at'?: string, 'run_level_metric_results'?: list<array<string, mixed>>, 'run_name'?: string, 'star_metric_result'?: array<string, mixed>, 'started_at'?: string, 'status'?: string, 'test_case_description'?: string, 'test_case_name'?: string, 'test_case_uuid'?: string, 'test_case_version'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_runs/'.Transport::segment($evaluationRunUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_evaluation_run',
            ['evaluation_run_uuid' => $evaluationRunUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}/results
     *
     * @return Response<array{'evaluation_run'?: array{'agent_deleted'?: bool, 'agent_deployment_name'?: string, 'agent_name'?: string, 'agent_uuid'?: string, 'agent_version_hash'?: string, 'agent_workspace_uuid'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'error_description'?: string, 'evaluation_run_uuid'?: string, 'evaluation_test_case_workspace_uuid'?: string, 'finished_at'?: string, 'pass_status'?: bool, 'queued_at'?: string, 'run_level_metric_results'?: list<array<string, mixed>>, 'run_name'?: string, 'star_metric_result'?: array<string, mixed>, 'started_at'?: string, 'status'?: string, 'test_case_description'?: string, 'test_case_name'?: string, 'test_case_uuid'?: string, 'test_case_version'?: int}, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'prompts'?: list<array<string, mixed>>}>
     */
    public function getEvaluationRunResults(
        string $evaluationRunUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_run'?: array{'agent_deleted'?: bool, 'agent_deployment_name'?: string, 'agent_name'?: string, 'agent_uuid'?: string, 'agent_version_hash'?: string, 'agent_workspace_uuid'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'error_description'?: string, 'evaluation_run_uuid'?: string, 'evaluation_test_case_workspace_uuid'?: string, 'finished_at'?: string, 'pass_status'?: bool, 'queued_at'?: string, 'run_level_metric_results'?: list<array<string, mixed>>, 'run_name'?: string, 'star_metric_result'?: array<string, mixed>, 'started_at'?: string, 'status'?: string, 'test_case_description'?: string, 'test_case_name'?: string, 'test_case_uuid'?: string, 'test_case_version'?: int}, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'prompts'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_runs/'.Transport::segment($evaluationRunUuid).'/results',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_evaluation_run_results',
            ['evaluation_run_uuid' => $evaluationRunUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}/results/{prompt_id}
     *
     * @return Response<array{'prompt'?: array{'evaluation_trace_spans'?: list<array<string, mixed>>, 'ground_truth'?: string, 'input'?: string, 'input_tokens'?: string, 'output'?: string, 'output_tokens'?: string, 'prompt_chunks'?: list<array<string, mixed>>, 'prompt_id'?: int, 'prompt_level_metric_results'?: list<array<string, mixed>>, 'trace_id'?: string}}>
     */
    public function getEvaluationRunPromptResults(
        string $evaluationRunUuid,
        int $promptId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'prompt'?: array{'evaluation_trace_spans'?: list<array<string, mixed>>, 'ground_truth'?: string, 'input'?: string, 'input_tokens'?: string, 'output'?: string, 'output_tokens'?: string, 'prompt_chunks'?: list<array<string, mixed>>, 'prompt_id'?: int, 'prompt_level_metric_results'?: list<array<string, mixed>>, 'trace_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_runs/'.Transport::segment($evaluationRunUuid).'/results/'.Transport::segment($promptId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_evaluation_run_prompt_results',
            ['evaluation_run_uuid' => $evaluationRunUuid, 'prompt_id' => $promptId],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_test_cases
     *
     * @return Response<array{'evaluation_test_cases'?: list<array<string, mixed>>}>
     */
    public function listEvaluationTestCases(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_test_cases'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_test_cases',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_evaluation_test_cases',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/evaluation_test_cases
     *
     * @return Response<array{'test_case_uuid'?: string}>
     */
    public function createEvaluationTestCase(
        ApiCreateEvaluationTestCaseInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'test_case_uuid'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_test_cases',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_evaluation_test_case',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_test_cases/{evaluation_test_case_uuid}/evaluation_runs
     *
     * @return Response<array{'evaluation_runs'?: list<array<string, mixed>>}>
     */
    public function listEvaluationRunsByTestCase(
        string $evaluationTestCaseUuid,
        ?int $evaluationTestCaseVersion = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_runs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_test_cases/'.Transport::segment($evaluationTestCaseUuid).'/evaluation_runs',
            ['evaluation_test_case_version' => $evaluationTestCaseVersion],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_evaluation_runs_by_test_case',
            ['evaluation_test_case_uuid' => $evaluationTestCaseUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/evaluation_test_cases/{test_case_uuid}
     *
     * @return Response<array{'evaluation_test_case'?: array{'archived_at'?: string, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'dataset'?: array<string, mixed>, 'dataset_name'?: string, 'dataset_uuid'?: string, 'description'?: string, 'latest_version_number_of_runs'?: int, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'star_metric'?: array<string, mixed>, 'test_case_uuid'?: string, 'total_runs'?: int, 'updated_at'?: string, 'updated_by_user_email'?: string, 'updated_by_user_id'?: string, 'version'?: int}}>
     */
    public function getEvaluationTestCase(
        string $testCaseUuid,
        ?int $evaluationTestCaseVersion = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_test_case'?: array{'archived_at'?: string, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'dataset'?: array<string, mixed>, 'dataset_name'?: string, 'dataset_uuid'?: string, 'description'?: string, 'latest_version_number_of_runs'?: int, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'star_metric'?: array<string, mixed>, 'test_case_uuid'?: string, 'total_runs'?: int, 'updated_at'?: string, 'updated_by_user_email'?: string, 'updated_by_user_id'?: string, 'version'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_test_cases/'.Transport::segment($testCaseUuid),
            ['evaluation_test_case_version' => $evaluationTestCaseVersion],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_evaluation_test_case',
            ['test_case_uuid' => $testCaseUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/evaluation_test_cases/{test_case_uuid}
     *
     * @return Response<array{'test_case_uuid'?: string, 'version'?: int}>
     */
    public function updateEvaluationTestCase(
        string $testCaseUuid,
        ApiUpdateEvaluationTestCaseInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'test_case_uuid'?: string, 'version'?: int}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/evaluation_test_cases/'.Transport::segment($testCaseUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_evaluation_test_case',
            ['test_case_uuid' => $testCaseUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/indexing_jobs
     *
     * @return Response<array{'jobs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listIndexingJobs(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'jobs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_indexing_jobs',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/indexing_jobs
     *
     * @return Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createIndexingJob(
        ApiStartKnowledgeBaseIndexingJobInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_indexing_job',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/indexing_jobs/{indexing_job_uuid}/data_sources
     *
     * @return Response<array{'indexed_data_sources'?: list<array<string, mixed>>}>
     */
    public function listIndexingJobDataSources(
        string $indexingJobUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'indexed_data_sources'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs/'.Transport::segment($indexingJobUuid).'/data_sources',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_indexing_job_data_sources',
            ['indexing_job_uuid' => $indexingJobUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/indexing_jobs/{indexing_job_uuid}/details_signed_url
     *
     * @return Response<array{'signed_url'?: string}>
     */
    public function getIndexingJobDetailsSignedUrl(
        string $indexingJobUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'signed_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs/'.Transport::segment($indexingJobUuid).'/details_signed_url',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_indexing_job_details_signed_url',
            ['indexing_job_uuid' => $indexingJobUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/indexing_jobs/{uuid}
     *
     * @return Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getIndexingJob(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_indexing_job',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/indexing_jobs/{uuid}/cancel
     *
     * @return Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function cancelIndexingJob(
        string $uuid,
        ApiCancelKnowledgeBaseIndexingJobInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'job'?: array{'completed_datasources'?: int, 'created_at'?: string, 'data_source_jobs'?: list<array<string, mixed>>, 'data_source_uuids'?: list<string>, 'finished_at'?: string, 'is_report_available'?: bool, 'knowledge_base_uuid'?: string, 'phase'?: string, 'started_at'?: string, 'status'?: string, 'tokens'?: int, 'total_datasources'?: int, 'total_tokens'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/indexing_jobs/'.Transport::segment($uuid).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_cancel_indexing_job',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/knowledge_bases
     *
     * @return Response<array{'knowledge_bases'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listKnowledgeBases(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_bases'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_knowledge_bases',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/knowledge_bases
     *
     * @return Response<array{'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}>
     */
    public function createKnowledgeBase(
        ApiCreateKnowledgeBaseInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_knowledge_base',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/knowledge_bases/data_sources/file_upload_presigned_urls
     *
     * @return Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}>
     */
    public function createDataSourceFileUploadPresignedUrls(
        ApiCreateDataSourceFileUploadPresignedUrlsInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/data_sources/file_upload_presigned_urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_data_source_file_upload_presigned_urls',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources
     *
     * @return Response<array{'knowledge_base_data_sources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listKnowledgeBaseDataSources(
        string $knowledgeBaseUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_base_data_sources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($knowledgeBaseUuid).'/data_sources',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_knowledge_base_data_sources',
            ['knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources
     *
     * @return Response<array{'knowledge_base_data_source'?: array{'aws_data_source'?: array<string, mixed>, 'bucket_name'?: string, 'chunking_algorithm'?: string, 'chunking_options'?: array<string, mixed>, 'created_at'?: string, 'dropbox_data_source'?: array<string, mixed>, 'file_upload_data_source'?: array<string, mixed>, 'google_drive_data_source'?: array<string, mixed>, 'item_path'?: string, 'last_datasource_indexing_job'?: array<string, mixed>, 'region'?: string, 'spaces_data_source'?: array<string, mixed>, 'updated_at'?: string, 'uuid'?: string, 'web_crawler_data_source'?: array<string, mixed>}}>
     */
    public function createKnowledgeBaseDataSource(
        string $knowledgeBaseUuid,
        ApiCreateKnowledgeBaseDataSourceInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_base_data_source'?: array{'aws_data_source'?: array<string, mixed>, 'bucket_name'?: string, 'chunking_algorithm'?: string, 'chunking_options'?: array<string, mixed>, 'created_at'?: string, 'dropbox_data_source'?: array<string, mixed>, 'file_upload_data_source'?: array<string, mixed>, 'google_drive_data_source'?: array<string, mixed>, 'item_path'?: string, 'last_datasource_indexing_job'?: array<string, mixed>, 'region'?: string, 'spaces_data_source'?: array<string, mixed>, 'updated_at'?: string, 'uuid'?: string, 'web_crawler_data_source'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($knowledgeBaseUuid).'/data_sources',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_knowledge_base_data_source',
            ['knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources/{data_source_uuid}
     *
     * @return Response<array{'data_source_uuid'?: string, 'knowledge_base_uuid'?: string}>
     */
    public function deleteKnowledgeBaseDataSource(
        string $knowledgeBaseUuid,
        string $dataSourceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data_source_uuid'?: string, 'knowledge_base_uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($knowledgeBaseUuid).'/data_sources/'.Transport::segment($dataSourceUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_knowledge_base_data_source',
            ['knowledge_base_uuid' => $knowledgeBaseUuid, 'data_source_uuid' => $dataSourceUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources/{data_source_uuid}
     *
     * @return Response<array{'knowledge_base_data_source'?: array{'aws_data_source'?: array<string, mixed>, 'bucket_name'?: string, 'chunking_algorithm'?: string, 'chunking_options'?: array<string, mixed>, 'created_at'?: string, 'dropbox_data_source'?: array<string, mixed>, 'file_upload_data_source'?: array<string, mixed>, 'google_drive_data_source'?: array<string, mixed>, 'item_path'?: string, 'last_datasource_indexing_job'?: array<string, mixed>, 'region'?: string, 'spaces_data_source'?: array<string, mixed>, 'updated_at'?: string, 'uuid'?: string, 'web_crawler_data_source'?: array<string, mixed>}}>
     */
    public function updateKnowledgeBaseDataSource(
        string $knowledgeBaseUuid,
        string $dataSourceUuid,
        ApiUpdateKnowledgeBaseDataSourceInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_base_data_source'?: array{'aws_data_source'?: array<string, mixed>, 'bucket_name'?: string, 'chunking_algorithm'?: string, 'chunking_options'?: array<string, mixed>, 'created_at'?: string, 'dropbox_data_source'?: array<string, mixed>, 'file_upload_data_source'?: array<string, mixed>, 'google_drive_data_source'?: array<string, mixed>, 'item_path'?: string, 'last_datasource_indexing_job'?: array<string, mixed>, 'region'?: string, 'spaces_data_source'?: array<string, mixed>, 'updated_at'?: string, 'uuid'?: string, 'web_crawler_data_source'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($knowledgeBaseUuid).'/data_sources/'.Transport::segment($dataSourceUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_knowledge_base_data_source',
            ['knowledge_base_uuid' => $knowledgeBaseUuid, 'data_source_uuid' => $dataSourceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/indexing_jobs
     *
     * @return Response<array{'jobs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listIndexingJobsByKnowledgeBase(
        string $knowledgeBaseUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'jobs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($knowledgeBaseUuid).'/indexing_jobs',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_indexing_jobs_by_knowledge_base',
            ['knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/knowledge_bases/{uuid}
     *
     * @return Response<array{'uuid'?: string}>
     */
    public function deleteKnowledgeBase(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_knowledge_base',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/knowledge_bases/{uuid}
     *
     * @return Response<array{'database_status'?: string, 'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}>
     */
    public function getKnowledgeBase(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'database_status'?: string, 'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_knowledge_base',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/knowledge_bases/{uuid}
     *
     * @return Response<array{'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}>
     */
    public function updateKnowledgeBase(
        string $uuid,
        ApiUpdateKnowledgeBaseInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'knowledge_base'?: array{'added_to_agent_at'?: string, 'created_at'?: string, 'database_id'?: string, 'embedding_model_uuid'?: string, 'is_public'?: bool, 'last_indexing_job'?: array<string, mixed>, 'name'?: string, 'project_id'?: string, 'region'?: string, 'reranking_config'?: array<string, mixed>, 'tags'?: list<string>, 'updated_at'?: string, 'user_id'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/knowledge_bases/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_knowledge_base',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/model_evaluation/datasets/file_upload_presigned_urls
     *
     * @return Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}>
     */
    public function createModelEvalDatasetUploadPresignedUrls(
        ApiCreateModelEvalDatasetUploadPresignedUrlsInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation/datasets/file_upload_presigned_urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_model_eval_dataset_upload_presigned_urls',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_metrics
     *
     * @param  'EVALUATION_METRIC_TURN_TYPE_UNSPECIFIED'|'EVALUATION_METRIC_TURN_TYPE_SINGLE_TURN'|'EVALUATION_METRIC_TURN_TYPE_MULTI_TURN'|null  $turnType
     * @return Response<array{'metrics'?: list<array<string, mixed>>}>
     */
    public function listModelEvaluationMetrics(
        ?string $turnType = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'metrics'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_metrics',
            ['turn_type' => $turnType],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_evaluation_metrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_presets
     *
     * @return Response<array{'presets'?: list<array<string, mixed>>}>
     */
    public function listModelEvaluationPresets(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'presets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_presets',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_evaluation_presets',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/model_evaluation_presets/{eval_preset_uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteModelEvaluationPreset(
        string $evalPresetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_presets/'.Transport::segment($evalPresetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_model_evaluation_preset',
            ['eval_preset_uuid' => $evalPresetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_presets/{eval_preset_uuid}
     *
     * @return Response<array{'preset'?: array{'candidate_inference_config'?: array<string, mixed>, 'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'candidate_system_prompt'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_preset_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'saved_sections'?: list<string>, 'star_metric'?: array<string, mixed>}}>
     */
    public function getModelEvaluationPreset(
        string $evalPresetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'preset'?: array{'candidate_inference_config'?: array<string, mixed>, 'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'candidate_system_prompt'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_preset_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'saved_sections'?: list<string>, 'star_metric'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_presets/'.Transport::segment($evalPresetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_evaluation_preset',
            ['eval_preset_uuid' => $evalPresetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_runs
     *
     * @param  'MODEL_EVALUATION_RUN_STATUS_UNSPECIFIED'|'MODEL_EVALUATION_RUN_QUEUED'|'MODEL_EVALUATION_RUN_RUNNING_DATASET'|'MODEL_EVALUATION_RUN_EVALUATING_RESULTS'|'MODEL_EVALUATION_RUN_CANCELLING'|'MODEL_EVALUATION_RUN_CANCELLED'|'MODEL_EVALUATION_RUN_SUCCESSFUL'|'MODEL_EVALUATION_RUN_PARTIALLY_SUCCESSFUL'|'MODEL_EVALUATION_RUN_FAILED'|null  $status
     * @param  list<'MODEL_EVALUATION_RUN_STATUS_UNSPECIFIED'|'MODEL_EVALUATION_RUN_QUEUED'|'MODEL_EVALUATION_RUN_RUNNING_DATASET'|'MODEL_EVALUATION_RUN_EVALUATING_RESULTS'|'MODEL_EVALUATION_RUN_CANCELLING'|'MODEL_EVALUATION_RUN_CANCELLED'|'MODEL_EVALUATION_RUN_SUCCESSFUL'|'MODEL_EVALUATION_RUN_PARTIALLY_SUCCESSFUL'|'MODEL_EVALUATION_RUN_FAILED'>|null  $statuses
     * @param  list<'CANDIDATE_MODEL_SOURCE_SERVERLESS'|'CANDIDATE_MODEL_SOURCE_DEDICATED'|'CANDIDATE_MODEL_SOURCE_ROUTER'>|null  $candidateTypes
     * @param  'MODEL_EVALUATION_RUN_SORT_FIELD_UNSPECIFIED'|'MODEL_EVALUATION_RUN_SORT_FIELD_CREATED_AT'|'MODEL_EVALUATION_RUN_SORT_FIELD_STATUS'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_candidate_types'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'runs'?: list<array<string, mixed>>}>
     */
    public function listModelEvaluationRuns(
        ?string $evalPresetUuid = null,
        ?string $status = null,
        ?int $page = null,
        ?int $perPage = null,
        ?array $statuses = null,
        ?array $candidateTypes = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_candidate_types'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'runs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs',
            ['eval_preset_uuid' => $evalPresetUuid, 'status' => $status, 'page' => $page, 'per_page' => $perPage, 'statuses' => $statuses, 'candidate_types' => $candidateTypes, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_evaluation_runs',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/model_evaluation_runs
     *
     * @return Response<array{'eval_run_uuid'?: string}>
     */
    public function createModelEvaluationRun(
        ApiCreateModelEvaluationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'eval_run_uuid'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_model_evaluation_run',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}
     *
     * @return Response<array{'error'?: string, 'status'?: string}>
     */
    public function deleteModelEvaluationRun(
        string $evalRunUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'error'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs/'.Transport::segment($evalRunUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_model_evaluation_run',
            ['eval_run_uuid' => $evalRunUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}
     *
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'results'?: list<array<string, mixed>>, 'run'?: array{'candidate_inference_config'?: array<string, mixed>, 'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'completed_at'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'epochs'?: int, 'error_description'?: string, 'eval_preset_name'?: string, 'eval_preset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'progress'?: array<string, mixed>, 'result_summary'?: array<string, mixed>, 'star_metric'?: array<string, mixed>, 'started_at'?: string, 'status'?: string}}>
     */
    public function getModelEvaluationRun(
        string $evalRunUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'results'?: list<array<string, mixed>>, 'run'?: array{'candidate_inference_config'?: array<string, mixed>, 'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'completed_at'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'epochs'?: int, 'error_description'?: string, 'eval_preset_name'?: string, 'eval_preset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'metrics'?: list<array<string, mixed>>, 'name'?: string, 'progress'?: array<string, mixed>, 'result_summary'?: array<string, mixed>, 'star_metric'?: array<string, mixed>, 'started_at'?: string, 'status'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs/'.Transport::segment($evalRunUuid),
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_evaluation_run',
            ['eval_run_uuid' => $evalRunUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}
     *
     * @return Response<array{'run'?: array{'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'name'?: string, 'progress'?: array<string, mixed>, 'status'?: string}}>
     */
    public function updateModelEvaluationRun(
        string $evalRunUuid,
        ApiUpdateModelEvaluationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run'?: array{'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'name'?: string, 'progress'?: array<string, mixed>, 'status'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs/'.Transport::segment($evalRunUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_model_evaluation_run',
            ['eval_run_uuid' => $evalRunUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}/cancel
     *
     * @return Response<array{'run'?: array{'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'name'?: string, 'progress'?: array<string, mixed>, 'status'?: string}}>
     */
    public function cancelModelEvaluationRun(
        string $evalRunUuid,
        ApiCancelModelEvaluationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run'?: array{'candidate_model_name'?: string, 'candidate_model_source'?: string, 'candidate_model_uuid'?: string, 'created_at'?: string, 'dataset_name'?: string, 'dataset_uuid'?: string, 'eval_run_uuid'?: string, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'name'?: string, 'progress'?: array<string, mixed>, 'status'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs/'.Transport::segment($evalRunUuid).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_cancel_model_evaluation_run',
            ['eval_run_uuid' => $evalRunUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}/results/download_url
     *
     * @return Response<array{'download_url'?: string, 'expires_at'?: string}>
     */
    public function getModelEvaluationRunResultsDownloadUrl(
        string $evalRunUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'download_url'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/model_evaluation_runs/'.Transport::segment($evalRunUuid).'/results/download_url',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_evaluation_run_results_download_url',
            ['eval_run_uuid' => $evalRunUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models
     *
     * @param  list<'MODEL_USECASE_UNKNOWN'|'MODEL_USECASE_AGENT'|'MODEL_USECASE_FINETUNED'|'MODEL_USECASE_KNOWLEDGEBASE'|'MODEL_USECASE_GUARDRAIL'|'MODEL_USECASE_REASONING'|'MODEL_USECASE_SERVERLESS'>|null  $usecases
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'models'?: list<array<string, mixed>>}>
     */
    public function listModels(
        ?array $usecases = null,
        ?bool $publicOnly = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'models'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models',
            ['usecases' => $usecases, 'public_only' => $publicOnly, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_models',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/api_keys
     *
     * @return Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listModelApiKeys(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/api_keys',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_api_keys',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/models/api_keys
     *
     * @return Response<mixed>
     */
    public function createModelApiKey(
        ApiCreateModelAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/api_keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_model_api_key',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/models/api_keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function deleteModelApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/api_keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_model_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/models/api_keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function updateModelApiKey(
        string $apiKeyUuid,
        ApiUpdateModelAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/api_keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_model_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/models/api_keys/{api_key_uuid}/regenerate
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}>
     */
    public function regenerateModelApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'name'?: string, 'secret_key'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/api_keys/'.Transport::segment($apiKeyUuid).'/regenerate',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_regenerate_model_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/catalog
     *
     * @param  list<string>|null  $modelType
     * @param  list<string>|null  $provider
     * @param  list<string>|null  $availability
     * @param  list<string>|null  $badges
     * @param  'MODEL_CATALOG_SORT_BY_CREATED_AT'|'MODEL_CATALOG_SORT_BY_NAME'|'MODEL_CATALOG_SORT_BY_PRICE'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @param  'MODEL_CATALOG_USE_CASE_UNSPECIFIED'|'MODEL_CATALOG_USE_CASE_CODING'|'MODEL_CATALOG_USE_CASE_AGENTS'|'MODEL_CATALOG_USE_CASE_AUDIO'|'MODEL_CATALOG_USE_CASE_IMAGE'|'MODEL_CATALOG_USE_CASE_VIDEO'|'MODEL_CATALOG_USE_CASE_EMBEDDING'|null  $useCase
     * @return Response<array{'available_availability'?: list<string>, 'available_badges'?: list<string>, 'available_model_types'?: list<string>, 'available_providers'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'data'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listModelCatalog(
        ?int $page = null,
        ?int $limit = null,
        ?string $search = null,
        ?array $modelType = null,
        ?array $provider = null,
        ?array $availability = null,
        ?array $badges = null,
        ?string $sortBy = null,
        ?int $perPage = null,
        ?string $sortDirection = null,
        ?string $useCase = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_availability'?: list<string>, 'available_badges'?: list<string>, 'available_model_types'?: list<string>, 'available_providers'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'data'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/catalog',
            ['page' => $page, 'limit' => $limit, 'search' => $search, 'model_type' => $modelType, 'provider' => $provider, 'availability' => $availability, 'badges' => $badges, 'sort_by' => $sortBy, 'per_page' => $perPage, 'sort_direction' => $sortDirection, 'use_case' => $useCase],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_catalog',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/catalog/{id}
     *
     * @return Response<array{'data'?: array{'availability'?: list<string>, 'badges'?: list<string>, 'benchmark_score'?: array<string, mixed>, 'capabilities'?: list<string>, 'code_snippets'?: array<string, mixed>, 'context_window'?: string, 'creator'?: string, 'description'?: string, 'hugging_face_id'?: string, 'id'?: string, 'max_output_tokens'?: string, 'modalities'?: array<string, mixed>, 'model_id'?: string, 'name'?: string, 'parameter_count'?: float, 'pricing'?: array<string, mixed>, 'pricing_detail'?: array<string, mixed>, 'provider'?: string, 'short_description'?: string, 'type'?: string}}>
     */
    public function getModelCatalogCard(
        string $id,
        ?string $modelId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data'?: array{'availability'?: list<string>, 'badges'?: list<string>, 'benchmark_score'?: array<string, mixed>, 'capabilities'?: list<string>, 'code_snippets'?: array<string, mixed>, 'context_window'?: string, 'creator'?: string, 'description'?: string, 'hugging_face_id'?: string, 'id'?: string, 'max_output_tokens'?: string, 'modalities'?: array<string, mixed>, 'model_id'?: string, 'name'?: string, 'parameter_count'?: float, 'pricing'?: array<string, mixed>, 'pricing_detail'?: array<string, mixed>, 'provider'?: string, 'short_description'?: string, 'type'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/catalog/'.Transport::segment($id),
            ['model_id' => $modelId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_catalog_card',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/catalog_v2
     *
     * @param  list<'MODEL_SERVING_UNSPECIFIED'|'MODEL_SERVING_SERVERLESS'|'MODEL_SERVING_DEDICATED'>|null  $serving
     * @param  list<'MODEL_CATALOG_BADGE_UNSPECIFIED'|'MODEL_CATALOG_BADGE_FEATURED'|'MODEL_CATALOG_BADGE_NEW'|'MODEL_CATALOG_BADGE_PREVIEW'|'MODEL_CATALOG_BADGE_DEPRECATING'|'MODEL_CATALOG_BADGE_INFERENCE_ROUTER'>|null  $badges
     * @param  list<'MODEL_MODALITY_UNSPECIFIED'|'MODEL_MODALITY_TEXT'|'MODEL_MODALITY_IMAGE'|'MODEL_MODALITY_AUDIO'|'MODEL_MODALITY_VIDEO'|'MODEL_MODALITY_EMBEDDING'|'MODEL_MODALITY_RANKING'|'MODEL_MODALITY_DECISIONS'>|null  $inputModality
     * @param  list<'MODEL_MODALITY_UNSPECIFIED'|'MODEL_MODALITY_TEXT'|'MODEL_MODALITY_IMAGE'|'MODEL_MODALITY_AUDIO'|'MODEL_MODALITY_VIDEO'|'MODEL_MODALITY_EMBEDDING'|'MODEL_MODALITY_RANKING'|'MODEL_MODALITY_DECISIONS'>|null  $outputModality
     * @param  list<'MODEL_CATALOG_PRODUCT_UNSPECIFIED'|'MODEL_CATALOG_PRODUCT_EVALUATIONS_JUDGE'|'MODEL_CATALOG_PRODUCT_HARNESS_RUNTIME'|'MODEL_CATALOG_PRODUCT_EVALUATION_CANDIDATE'>|null  $product
     * @param  list<string>|null  $capabilities
     * @param  list<'MODEL_CATALOG_ITEM_TYPE_UNSPECIFIED'|'MODEL_CATALOG_ITEM_TYPE_MODEL'|'MODEL_CATALOG_ITEM_TYPE_INFERENCE_ROUTER'>|null  $itemType
     * @param  'MODEL_CATALOG_SORT_BY_CREATED_AT'|'MODEL_CATALOG_SORT_BY_NAME'|'MODEL_CATALOG_SORT_BY_PRICE'|'MODEL_CATALOG_SORT_BY_E2E_LATENCY_P50'|'MODEL_CATALOG_SORT_BY_THROUGHPUT_P50'|'MODEL_CATALOG_SORT_BY_TTFT_P50'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @param  list<string>|null  $creator
     * @return Response<array{'available_badges'?: list<string>, 'available_creators'?: list<string>, 'available_input_modalities'?: list<string>, 'available_model_types'?: list<string>, 'available_output_modalities'?: list<string>, 'available_products'?: list<string>, 'available_serving'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'data'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listModelCatalogV2(
        ?int $page = null,
        ?int $perPage = null,
        ?string $search = null,
        ?array $serving = null,
        ?array $badges = null,
        ?array $inputModality = null,
        ?array $outputModality = null,
        ?array $product = null,
        ?array $capabilities = null,
        ?array $itemType = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?array $creator = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_badges'?: list<string>, 'available_creators'?: list<string>, 'available_input_modalities'?: list<string>, 'available_model_types'?: list<string>, 'available_output_modalities'?: list<string>, 'available_products'?: list<string>, 'available_serving'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'data'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/catalog_v2',
            ['page' => $page, 'per_page' => $perPage, 'search' => $search, 'serving' => $serving, 'badges' => $badges, 'input_modality' => $inputModality, 'output_modality' => $outputModality, 'product' => $product, 'capabilities' => $capabilities, 'item_type' => $itemType, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection, 'creator' => $creator],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_catalog_v2',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/catalog_v2/{id}
     *
     * @return Response<array{'data'?: array{'badges'?: list<string>, 'capabilities'?: list<string>, 'code_snippets'?: array<string, mixed>, 'context_window'?: string, 'created_at'?: string, 'creator'?: string, 'description'?: string, 'huggingface_repo_id'?: string, 'id'?: string, 'input_modality'?: list<string>, 'item_type'?: string, 'liveliness'?: array<string, mixed>, 'max_output_tokens'?: string, 'max_tokens'?: array<string, mixed>, 'model_id'?: string, 'name'?: string, 'output_modality'?: list<string>, 'parameter_count_in_billions'?: float, 'performance'?: array<string, mixed>, 'pricing'?: array<string, mixed>, 'pricing_detail'?: array<string, mixed>, 'products'?: list<string>, 'provider'?: string, 'reasoning_efforts'?: list<string>, 'scaled_pricing_enabled'?: bool, 'serving'?: list<string>, 'short_description'?: string, 'supported_endpoints'?: list<string>, 'supports_temperature'?: bool, 'temperature'?: array<string, mixed>, 'thinking'?: bool, 'top_p'?: array<string, mixed>, 'type'?: string}}>
     */
    public function getModelCatalogCardV2(
        string $id,
        ?string $modelId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data'?: array{'badges'?: list<string>, 'capabilities'?: list<string>, 'code_snippets'?: array<string, mixed>, 'context_window'?: string, 'created_at'?: string, 'creator'?: string, 'description'?: string, 'huggingface_repo_id'?: string, 'id'?: string, 'input_modality'?: list<string>, 'item_type'?: string, 'liveliness'?: array<string, mixed>, 'max_output_tokens'?: string, 'max_tokens'?: array<string, mixed>, 'model_id'?: string, 'name'?: string, 'output_modality'?: list<string>, 'parameter_count_in_billions'?: float, 'performance'?: array<string, mixed>, 'pricing'?: array<string, mixed>, 'pricing_detail'?: array<string, mixed>, 'products'?: list<string>, 'provider'?: string, 'reasoning_efforts'?: list<string>, 'scaled_pricing_enabled'?: bool, 'serving'?: list<string>, 'short_description'?: string, 'supported_endpoints'?: list<string>, 'supports_temperature'?: bool, 'temperature'?: array<string, mixed>, 'thinking'?: bool, 'top_p'?: array<string, mixed>, 'type'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/catalog_v2/'.Transport::segment($id),
            ['model_id' => $modelId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_catalog_card_v2',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/routers
     *
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'model_routers'?: list<array<string, mixed>>}>
     */
    public function listModelRouters(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'model_routers'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_routers',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/models/routers
     *
     * @return Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createModelRouter(
        ApiCreateModelRouterInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_model_router',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/routers/presets
     *
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'presets'?: list<array<string, mixed>>}>
     */
    public function listModelRouterPresets(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'presets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers/presets',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_router_presets',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/routers/tasks/presets
     *
     * @return Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'tasks'?: list<array<string, mixed>>}>
     */
    public function listModelRouterTaskPresets(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'tasks'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers/tasks/presets',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_model_router_task_presets',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/models/routers/{uuid}
     *
     * @return Response<array{'uuid'?: string}>
     */
    public function deleteModelRouter(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_model_router',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/models/routers/{uuid}
     *
     * @return Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getModelRouter(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_model_router',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/models/routers/{uuid}
     *
     * @return Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateModelRouter(
        string $uuid,
        ApiUpdateModelRouterInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model_router'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'description'?: string, 'name'?: string, 'regions'?: list<string>, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/models/routers/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_model_router',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/oauth2/dropbox/tokens
     *
     * @return Response<array{'refresh_token'?: string, 'token'?: string}>
     */
    public function createOauth2DropboxTokens(
        ApiDropboxOauth2GetTokensInput|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'refresh_token'?: string, 'token'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/oauth2/dropbox/tokens',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_oauth2_dropbox_tokens',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/oauth2/url
     *
     * @return Response<array{'url'?: string}>
     */
    public function getOauth2Url(
        ?string $type = null,
        ?string $redirectUrl = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/oauth2/url',
            ['type' => $type, 'redirect_url' => $redirectUrl],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_oauth2_url',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/openai/keys
     *
     * @return Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listOpenaiApiKeys(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_infos'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_openai_api_keys',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/openai/keys
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createOpenaiApiKey(
        ApiCreateOpenAIAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_openai_api_key',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/openai/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function deleteOpenaiApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_openai_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/openai/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getOpenaiApiKey(
        string $apiKeyUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_openai_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/openai/keys/{api_key_uuid}
     *
     * @return Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateOpenaiApiKey(
        string $apiKeyUuid,
        ApiUpdateOpenAIAPIKeyInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_key_info'?: array{'created_at'?: string, 'created_by'?: string, 'deleted_at'?: string, 'models'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys/'.Transport::segment($apiKeyUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_openai_api_key',
            ['api_key_uuid' => $apiKeyUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/openai/keys/{uuid}/agents
     *
     * @return Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgentsByOpenaiKey(
        string $uuid,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/openai/keys/'.Transport::segment($uuid).'/agents',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agents_by_openai_key',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/regions
     *
     * @return Response<array{'regions'?: list<array<string, mixed>>}>
     */
    public function listDatacenterRegions(
        ?bool $servesInference = null,
        ?bool $servesBatch = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'regions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/regions',
            ['serves_inference' => $servesInference, 'serves_batch' => $servesBatch],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_datacenter_regions',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_library
     *
     * @param  'SCENARIO_LIBRARY_SORT_FIELD_UNSPECIFIED'|'SCENARIO_LIBRARY_SORT_FIELD_NAME'|'SCENARIO_LIBRARY_SORT_FIELD_CREATED_AT'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_categories'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}>
     */
    public function listScenarioLibrary(
        ?int $page = null,
        ?int $perPage = null,
        ?string $category = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_categories'?: list<string>, 'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_library',
            ['page' => $page, 'per_page' => $perPage, 'category' => $category, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_scenario_library',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scenario_library/{library_scenario_uuid}/create_scenario_set
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function createScenarioSetFromLibrary(
        string $libraryScenarioUuid,
        ApiCreateScenarioSetFromLibraryInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_library/'.Transport::segment($libraryScenarioUuid).'/create_scenario_set',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_scenario_set_from_library',
            ['library_scenario_uuid' => $libraryScenarioUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_library/{library_scenario_uuid}/scenarios
     *
     * @param  'SCENARIO_SORT_FIELD_UNSPECIFIED'|'SCENARIO_SORT_FIELD_FILE_ORDER'|'SCENARIO_SORT_FIELD_NAME'|'SCENARIO_SORT_FIELD_DESCRIPTION'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}>
     */
    public function listScenarioLibraryScenarios(
        string $libraryScenarioUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_library/'.Transport::segment($libraryScenarioUuid).'/scenarios',
            ['page' => $page, 'per_page' => $perPage, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_scenario_library_scenarios',
            ['library_scenario_uuid' => $libraryScenarioUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_sets
     *
     * @param  list<'SCENARIO_SET_STATUS_UNSPECIFIED'|'SCENARIO_SET_STATUS_GENERATING'|'SCENARIO_SET_STATUS_READY'|'SCENARIO_SET_STATUS_FAILED'|'SCENARIO_SET_STATUS_CANCELLED'>|null  $statuses
     * @param  list<'SCENARIO_SET_SOURCE_KIND_UNSPECIFIED'|'SCENARIO_SET_SOURCE_KIND_USER_UPLOAD'|'SCENARIO_SET_SOURCE_KIND_GOAL_GENERATED'|'SCENARIO_SET_SOURCE_KIND_LIBRARY'|'SCENARIO_SET_SOURCE_KIND_SIGNAL_GENERATED'>|null  $sourceKinds
     * @param  'SCENARIO_SET_SORT_FIELD_UNSPECIFIED'|'SCENARIO_SET_SORT_FIELD_CREATED_AT'|'SCENARIO_SET_SORT_FIELD_NAME'|'SCENARIO_SET_SORT_FIELD_STATUS'|'SCENARIO_SET_SORT_FIELD_SCENARIO_COUNT'|'SCENARIO_SET_SORT_FIELD_UPDATED_AT'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_source_kinds'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenario_sets'?: list<array<string, mixed>>}>
     */
    public function listScenarioSets(
        ?int $page = null,
        ?int $perPage = null,
        ?array $statuses = null,
        ?array $sourceKinds = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_source_kinds'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenario_sets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets',
            ['page' => $page, 'per_page' => $perPage, 'statuses' => $statuses, 'source_kinds' => $sourceKinds, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_scenario_sets',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scenario_sets
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function createScenarioSet(
        ApiCreateScenarioSetInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_scenario_set',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scenario_sets/file_upload_presigned_urls
     *
     * @return Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}>
     */
    public function createScenarioSetUploadPresignedUrls(
        ApiCreateScenarioSetUploadPresignedUrlsInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'request_id'?: string, 'uploads'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/file_upload_presigned_urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_scenario_set_upload_presigned_urls',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scenario_sets/generate
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function createGeneratedScenarioSet(
        ApiGenerateScenarioSetInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/generate',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_generated_scenario_set',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/scenario_sets/{scenario_set_uuid}
     *
     * @return Response<array{'scenario_set_uuid'?: string}>
     */
    public function deleteScenarioSet(
        string $scenarioSetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set_uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_scenario_set',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function getScenarioSet(
        string $scenarioSetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_scenario_set',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/scenario_sets/{scenario_set_uuid}
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function updateScenarioSet(
        string $scenarioSetUuid,
        ApiUpdateScenarioSetInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_scenario_set',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}/download_url
     *
     * @return Response<array{'download_url'?: string, 'expires_at'?: string}>
     */
    public function getScenarioSetDownloadUrl(
        string $scenarioSetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'download_url'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid).'/download_url',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_scenario_set_download_url',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scenario_sets/{scenario_set_uuid}/duplicate
     *
     * @return Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}>
     */
    public function createDuplicateScenarioSet(
        string $scenarioSetUuid,
        ApiDuplicateScenarioSetInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_set'?: array{'bucket_name'?: string, 'bucket_region'?: string, 'created_at'?: string, 'deleted_at'?: string, 'description'?: string, 'failure_reason'?: string, 'generator_model_uuid'?: string, 'library_scenario_uuid'?: string, 'name'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'source_export_id'?: string, 'source_goal_description'?: string, 'source_kind'?: string, 'spaces_key'?: string, 'status'?: string, 'updated_at'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid).'/duplicate',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_duplicate_scenario_set',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}/scenarios
     *
     * @param  'SCENARIO_SORT_FIELD_UNSPECIFIED'|'SCENARIO_SORT_FIELD_FILE_ORDER'|'SCENARIO_SORT_FIELD_NAME'|'SCENARIO_SORT_FIELD_DESCRIPTION'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}>
     */
    public function listScenarios(
        string $scenarioSetUuid,
        ?int $page = null,
        ?int $perPage = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'scenarios'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scenario_sets/'.Transport::segment($scenarioSetUuid).'/scenarios',
            ['page' => $page, 'per_page' => $perPage, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_scenarios',
            ['scenario_set_uuid' => $scenarioSetUuid],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/scheduled-indexing
     *
     * @return Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createScheduledIndexing(
        ApiCreateScheduledIndexingInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/scheduled-indexing',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_scheduled_indexing',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/scheduled-indexing/knowledge-base/{knowledge_base_uuid}
     *
     * @return Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getScheduledIndexing(
        string $knowledgeBaseUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/scheduled-indexing/knowledge-base/'.Transport::segment($knowledgeBaseUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_scheduled_indexing',
            ['knowledge_base_uuid' => $knowledgeBaseUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/scheduled-indexing/{uuid}
     *
     * @return Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function deleteScheduledIndexing(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'indexing_info'?: array{'created_at'?: string, 'days'?: list<int>, 'deleted_at'?: string, 'is_active'?: bool, 'knowledge_base_uuid'?: string, 'last_ran_at'?: string, 'next_run_at'?: string, 'time'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/scheduled-indexing/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_scheduled_indexing',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs
     *
     * @param  list<'SIMULATION_RUN_STATUS_UNSPECIFIED'|'SIMULATION_RUN_STATUS_PENDING'|'SIMULATION_RUN_STATUS_RUNNING'|'SIMULATION_RUN_STATUS_SUCCEEDED'|'SIMULATION_RUN_STATUS_FAILED'|'SIMULATION_RUN_STATUS_CANCELLED'|'SIMULATION_RUN_STATUS_EVALUATING'|'SIMULATION_RUN_STATUS_PARTIALLY_SUCCESSFUL'>|null  $statuses
     * @param  'SIMULATION_RUN_SORT_FIELD_UNSPECIFIED'|'SIMULATION_RUN_SORT_FIELD_CREATED_AT'|'SIMULATION_RUN_SORT_FIELD_NAME'|'SIMULATION_RUN_SORT_FIELD_STATUS'|'SIMULATION_RUN_SORT_FIELD_UPDATED_AT'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'simulation_runs'?: list<array<string, mixed>>}>
     */
    public function listSimulationRuns(
        ?string $scenarioSetUuid = null,
        ?int $page = null,
        ?int $perPage = null,
        ?array $statuses = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_statuses'?: list<string>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'simulation_runs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs',
            ['scenario_set_uuid' => $scenarioSetUuid, 'page' => $page, 'per_page' => $perPage, 'statuses' => $statuses, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_simulation_runs',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/simulation_runs
     *
     * @return Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}>
     */
    public function createSimulationRun(
        ApiCreateSimulationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_simulation_run',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/simulation_runs/{run_uuid}
     *
     * @return Response<array{'run_uuid'?: string}>
     */
    public function deleteSimulationRun(
        string $runUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run_uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_simulation_run',
            ['run_uuid' => $runUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs/{run_uuid}
     *
     * @return Response<array{'scenario_results'?: list<array<string, mixed>>, 'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}>
     */
    public function getSimulationRun(
        string $runUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scenario_results'?: list<array<string, mixed>>, 'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_simulation_run',
            ['run_uuid' => $runUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/simulation_runs/{run_uuid}
     *
     * @return Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}>
     */
    public function updateSimulationRun(
        string $runUuid,
        ApiUpdateSimulationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_simulation_run',
            ['run_uuid' => $runUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/gen-ai/simulation_runs/{run_uuid}/cancel
     *
     * @return Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}>
     */
    public function patchCancelSimulationRun(
        string $runUuid,
        ApiCancelSimulationRunInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'simulation_run'?: array{'agent_config'?: array<string, mixed>, 'created_at'?: string, 'created_by_user_email'?: string, 'created_by_user_id'?: string, 'deleted_at'?: string, 'evaluation_run_uuid'?: string, 'exploration_budget'?: int, 'failure_reason'?: string, 'episodes_finished'?: int, 'judge_model_name'?: string, 'judge_model_uuid'?: string, 'max_turns'?: int, 'name'?: string, 'result_summary'?: array<string, mixed>, 'run_uuid'?: string, 'scenario_count'?: int, 'scenario_set_uuid'?: string, 'status'?: string, 'total_episodes'?: int, 'updated_at'?: string, 'user_simulator_config'?: array<string, mixed>, 'user_simulator_model_name'?: string, 'user_simulator_model_uuid'?: string, 'workflow_uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_patch_cancel_simulation_run',
            ['run_uuid' => $runUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes
     *
     * @param  list<'SIMULATION_EPISODE_STATUS_UNSPECIFIED'|'SIMULATION_EPISODE_STATUS_RUNNING'|'SIMULATION_EPISODE_STATUS_FINISHED'|'SIMULATION_EPISODE_STATUS_FAILED'|'SIMULATION_EPISODE_STATUS_PREPARING'>|null  $statuses
     * @param  list<'SIMULATION_EPISODE_VERDICT_UNSPECIFIED'|'SIMULATION_EPISODE_VERDICT_SUCCESS'|'SIMULATION_EPISODE_VERDICT_FAILURE'|'SIMULATION_EPISODE_VERDICT_INCONCLUSIVE'>|null  $verdicts
     * @param  'SIMULATION_EPISODE_SORT_FIELD_UNSPECIFIED'|'SIMULATION_EPISODE_SORT_FIELD_SCENARIO'|'SIMULATION_EPISODE_SORT_FIELD_CREATED_AT'|'SIMULATION_EPISODE_SORT_FIELD_STATUS'|'SIMULATION_EPISODE_SORT_FIELD_VERDICT'|null  $sortBy
     * @param  'SORT_DIRECTION_UNSPECIFIED'|'SORT_DIRECTION_ASC'|'SORT_DIRECTION_DESC'|null  $sortDirection
     * @return Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_statuses'?: list<string>, 'available_verdicts'?: list<string>, 'episodes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listSimulationEpisodes(
        string $runUuid,
        ?string $scenarioUuid = null,
        ?int $page = null,
        ?int $perPage = null,
        ?array $statuses = null,
        ?array $verdicts = null,
        ?string $search = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_sort_by'?: list<string>, 'available_sort_directions'?: list<string>, 'available_statuses'?: list<string>, 'available_verdicts'?: list<string>, 'episodes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid).'/episodes',
            ['scenario_uuid' => $scenarioUuid, 'page' => $page, 'per_page' => $perPage, 'statuses' => $statuses, 'verdicts' => $verdicts, 'search' => $search, 'sort_by' => $sortBy, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_simulation_episodes',
            ['run_uuid' => $runUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}
     *
     * @return Response<array{'episode'?: array{'created_at'?: string, 'duration_sec'?: string, 'failure_reason'?: string, 'episode_index'?: int, 'episode_uuid'?: string, 'judge_reasoning'?: string, 'run_uuid'?: string, 'scenario_uuid'?: string, 'session_id'?: string, 'status'?: string, 'token_usage'?: array<string, mixed>, 'trajectory_bucket_name'?: string, 'trajectory_bucket_region'?: string, 'trajectory_spaces_key'?: string, 'updated_at'?: string, 'verdict'?: string}}>
     */
    public function getSimulationEpisode(
        string $runUuid,
        string $episodeUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'episode'?: array{'created_at'?: string, 'duration_sec'?: string, 'failure_reason'?: string, 'episode_index'?: int, 'episode_uuid'?: string, 'judge_reasoning'?: string, 'run_uuid'?: string, 'scenario_uuid'?: string, 'session_id'?: string, 'status'?: string, 'token_usage'?: array<string, mixed>, 'trajectory_bucket_name'?: string, 'trajectory_bucket_region'?: string, 'trajectory_spaces_key'?: string, 'updated_at'?: string, 'verdict'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid).'/episodes/'.Transport::segment($episodeUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_simulation_episode',
            ['run_uuid' => $runUuid, 'episode_uuid' => $episodeUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}/trajectory
     *
     * @return Response<array{'trajectory'?: array{'agent_id'?: string, 'completed_at'?: string, 'duration_sec'?: string, 'evaluation_metrics'?: list<array<string, mixed>>, 'failure_reason'?: string, 'episode_index'?: int, 'episode_uuid'?: string, 'judge'?: array<string, mixed>, 'max_turns'?: int, 'messages'?: list<array<string, mixed>>, 'run_uuid'?: string, 'scenario_uuid'?: string, 'session_id'?: string, 'started_at'?: string, 'status'?: string, 'token_usage'?: array<string, mixed>, 'turn_count'?: int, 'verdict'?: string}}>
     */
    public function getSimulationEpisodeTrajectory(
        string $runUuid,
        string $episodeUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trajectory'?: array{'agent_id'?: string, 'completed_at'?: string, 'duration_sec'?: string, 'evaluation_metrics'?: list<array<string, mixed>>, 'failure_reason'?: string, 'episode_index'?: int, 'episode_uuid'?: string, 'judge'?: array<string, mixed>, 'max_turns'?: int, 'messages'?: list<array<string, mixed>>, 'run_uuid'?: string, 'scenario_uuid'?: string, 'session_id'?: string, 'started_at'?: string, 'status'?: string, 'token_usage'?: array<string, mixed>, 'turn_count'?: int, 'verdict'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid).'/episodes/'.Transport::segment($episodeUuid).'/trajectory',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_simulation_episode_trajectory',
            ['run_uuid' => $runUuid, 'episode_uuid' => $episodeUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}/trajectory_url
     *
     * @return Response<array{'download_url'?: string, 'expires_at'?: string}>
     */
    public function getSimulationEpisodeTrajectoryUrl(
        string $runUuid,
        string $episodeUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'download_url'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/simulation_runs/'.Transport::segment($runUuid).'/episodes/'.Transport::segment($episodeUuid).'/trajectory_url',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_simulation_episode_trajectory_url',
            ['run_uuid' => $runUuid, 'episode_uuid' => $episodeUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/workspaces
     *
     * @return Response<array{'workspaces'?: list<array<string, mixed>>}>
     */
    public function listWorkspaces(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspaces'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_workspaces',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/gen-ai/workspaces
     *
     * @return Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function createWorkspace(
        ApiCreateWorkspaceInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_create_workspace',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/gen-ai/workspaces/{workspace_uuid}
     *
     * @return Response<array{'workspace_uuid'?: string}>
     */
    public function deleteWorkspace(
        string $workspaceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace_uuid'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_delete_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/workspaces/{workspace_uuid}
     *
     * @return Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function getWorkspace(
        string $workspaceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_get_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/workspaces/{workspace_uuid}
     *
     * @return Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateWorkspace(
        string $workspaceUuid,
        ApiUpdateWorkspaceInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/workspaces/{workspace_uuid}/agents
     *
     * @return Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}>
     */
    public function listAgentsByWorkspace(
        string $workspaceUuid,
        ?bool $onlyDeployed = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agents'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>}, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid).'/agents',
            ['only_deployed' => $onlyDeployed, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_agents_by_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/gen-ai/workspaces/{workspace_uuid}/agents
     *
     * @return Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}>
     */
    public function updateAgentsWorkspace(
        string $workspaceUuid,
        ApiMoveAgentsToWorkspaceInputPublic|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'agents'?: list<array<string, mixed>>, 'created_at'?: string, 'created_by'?: string, 'created_by_email'?: string, 'deleted_at'?: string, 'description'?: string, 'evaluation_test_cases'?: list<array<string, mixed>>, 'name'?: string, 'updated_at'?: string, 'uuid'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid).'/agents',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'genai_update_agents_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/gen-ai/workspaces/{workspace_uuid}/evaluation_test_cases
     *
     * @return Response<array{'evaluation_test_cases'?: list<array<string, mixed>>}>
     */
    public function listEvaluationTestCasesByWorkspace(
        string $workspaceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'evaluation_test_cases'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/gen-ai/workspaces/'.Transport::segment($workspaceUuid).'/evaluation_test_cases',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'genai_list_evaluation_test_cases_by_workspace',
            ['workspace_uuid' => $workspaceUuid],
        );

        return $response;
    }
}
