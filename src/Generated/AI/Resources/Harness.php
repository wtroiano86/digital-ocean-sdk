<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use Psr\Http\Message\StreamInterface;
use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Harness\AgentConfigCloneRequest;
use WTroiano\DigitalOcean\Requests\Harness\AgentConfigCreateRequest;
use WTroiano\DigitalOcean\Requests\Harness\CancelSessionTurnRequest;
use WTroiano\DigitalOcean\Requests\Harness\CancelSessionWorkspaceTransferRequest;
use WTroiano\DigitalOcean\Requests\Harness\CommitSessionWorkspaceTransferRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateCheckpointRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateProviderConnectionRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateSessionConfigRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateSessionWorkspacePartUploadUrlsRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateSessionWorkspaceTransferRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateTemplateRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateTriggerRequest;
use WTroiano\DigitalOcean\Requests\Harness\CreateWorkspaceRequest;
use WTroiano\DigitalOcean\Requests\Harness\ExecInSandboxRequest;
use WTroiano\DigitalOcean\Requests\Harness\ForkSessionRequest;
use WTroiano\DigitalOcean\Requests\Harness\PatchSessionRequest;
use WTroiano\DigitalOcean\Requests\Harness\ResolveHitlRequest;
use WTroiano\DigitalOcean\Requests\Harness\SendInputRequest;
use WTroiano\DigitalOcean\Requests\Harness\StartProviderConnectRequest;
use WTroiano\DigitalOcean\Requests\Harness\StartSessionUpgradeRequest;
use WTroiano\DigitalOcean\Requests\Harness\UpdateTemplateRequest;
use WTroiano\DigitalOcean\Requests\Harness\UpdateTriggerRequest;
use WTroiano\DigitalOcean\Requests\Harness\WriteExecStdinRequest;

final readonly class Harness
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/harness-runtime/auth/{provider}
     *
     * @return Response<array{'provider'?: string, 'status'?: string, 'connect_url'?: string, 'poll_url'?: string, 'verification_code'?: string, 'expires_at'?: string}>
     */
    public function createProviderConnect(
        string $provider,
        StartProviderConnectRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'provider'?: string, 'status'?: string, 'connect_url'?: string, 'poll_url'?: string, 'verification_code'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_provider_connect',
            ['provider' => $provider],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/auth/{provider}/connections
     *
     * @return Response<array{'connections'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listProviderConnections(
        string $provider,
        ?string $userId = null,
        ?string $status = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connections'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/connections',
            ['user_id' => $userId, 'status' => $status, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_provider_connections',
            ['provider' => $provider],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/auth/{provider}/connections
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}>
     */
    public function createProviderConnection(
        string $provider,
        CreateProviderConnectionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/connections',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_provider_connection',
            ['provider' => $provider],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/auth/{provider}/connections/{connection_id}
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}>
     */
    public function deleteProviderConnection(
        string $provider,
        string $connectionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/connections/'.Transport::segment($connectionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_provider_connection',
            ['provider' => $provider, 'connection_id' => $connectionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/auth/{provider}/connections/{connection_id}
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}>
     */
    public function getProviderConnection(
        string $provider,
        string $connectionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/connections/'.Transport::segment($connectionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_provider_connection',
            ['provider' => $provider, 'connection_id' => $connectionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/auth/{provider}/connections/{connection_id}/reconnect
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}>
     */
    public function postProviderConnectionReconnect(
        string $provider,
        string $connectionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'owning_user_id'?: string, 'deletion_protected'?: bool, 'created_at'?: string, 'updated_at'?: string, 'oauth'?: array<string, mixed>}, 'authorization'?: array{'status'?: string, 'connect_url'?: string, 'verification_code'?: string, 'expires_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/connections/'.Transport::segment($connectionId).'/reconnect',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_post_provider_connection_reconnect',
            ['provider' => $provider, 'connection_id' => $connectionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/auth/{provider}/poll
     *
     * @return Response<array{'provider'?: string, 'status'?: string, 'expires_at'?: string}>
     */
    public function getProviderConnect(
        string $provider,
        string $pollUrl,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'provider'?: string, 'status'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/auth/'.Transport::segment($provider).'/poll',
            ['poll_url' => $pollUrl],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_provider_connect',
            ['provider' => $provider],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/configs
     *
     * @return Response<array{'configs'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listConfigs(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $search = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'configs'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'search' => $search],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_configs',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/configs
     *
     * @return Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}>
     */
    public function createConfig(
        AgentConfigCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_config',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/configs/{config_id}
     *
     * @return Response<null>
     */
    public function deleteConfig(
        string $configId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs/'.Transport::segment($configId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_config',
            ['config_id' => $configId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/configs/{config_id}
     *
     * @return Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}>
     */
    public function getConfig(
        string $configId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs/'.Transport::segment($configId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_config',
            ['config_id' => $configId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/configs/{config_id}/clone
     *
     * @return Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}>
     */
    public function createConfigClone(
        string $configId,
        AgentConfigCloneRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'config'?: array{'id': string, 'name': string, 'agentspec_schema_version': string, 'manifest': array<string, mixed>, 'content_hash': string, 'insights'?: array<string, mixed>, 'created_by': string, 'created_at': string, 'updated_at': string, 'credentials'?: list<array<string, mixed>>, 'region'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs/'.Transport::segment($configId).'/clone',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_config_clone',
            ['config_id' => $configId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/configs/{config_id}/sessions
     *
     * @param  'SESSION_STATUS_UNSPECIFIED'|'SESSION_STATUS_PROVISIONING'|'SESSION_STATUS_READY'|'SESSION_STATUS_DETACHED'|'SESSION_STATUS_DESTROYING'|'SESSION_STATUS_DESTROYED'|'SESSION_STATUS_FAILED'|'SESSION_STATUS_PAUSED'|'SESSION_STATUS_ALL'|null  $status
     * @return Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listConfigSessions(
        string $configId,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/configs/'.Transport::segment($configId).'/sessions',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_config_sessions',
            ['config_id' => $configId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/image-messages
     *
     * @param  'vulnerability'|null  $type
     * @return Response<array{'resources'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listImageMessages(
        ?string $type = null,
        ?string $sessionName = null,
        ?string $checkpointName = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/image-messages',
            ['type' => $type, 'session_name' => $sessionName, 'checkpoint_name' => $checkpointName, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_image_messages',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/regions
     *
     * @return Response<array{'regions'?: list<array<string, mixed>>}>
     */
    public function listRegions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'regions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/regions',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_regions',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions
     *
     * @param  'SESSION_STATUS_UNSPECIFIED'|'SESSION_STATUS_PROVISIONING'|'SESSION_STATUS_READY'|'SESSION_STATUS_DETACHED'|'SESSION_STATUS_DESTROYING'|'SESSION_STATUS_DESTROYED'|'SESSION_STATUS_FAILED'|'SESSION_STATUS_PAUSED'|'SESSION_STATUS_UPDATING'|'SESSION_STATUS_ALL'|'SESSION_STATUS_LOCKED'|null  $status
     * @return Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSessions(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $status = null,
        ?string $name = null,
        ?string $search = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'status' => $status, 'name' => $name, 'search' => $search],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_sessions',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions
     *
     * @return Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}>
     */
    public function createSession(
        CreateSessionConfigRequest $body,
        ?string $xDeviceUUID = null,
        ?string $openaiSessionId = null,
        ?bool $resumeOnTopoff = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions',
            ['openai_session_id' => $openaiSessionId, 'resume_on_topoff' => $resumeOnTopoff],
            ['X-Device-UUID' => $xDeviceUUID],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/policy/validate
     *
     * @return Response<array{'agent'?: string, 'version'?: string, 'ok'?: bool, 'defaultAction'?: string, 'defaultActionVerdict'?: string, 'defaultActionRendered'?: string, 'defaultActionReason'?: string, 'verdicts'?: list<array<string, mixed>>}>
     */
    public function validateSessionPolicy(
        string|StreamInterface $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'agent'?: string, 'version'?: string, 'ok'?: bool, 'defaultAction'?: string, 'defaultActionVerdict'?: string, 'defaultActionRendered'?: string, 'defaultActionReason'?: string, 'verdicts'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/policy/validate',
            [],
            [],
            $body,
            $options,
            'application/x-yaml',
            true,
            'harness_validate_session_policy',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/sandbox/sizes
     *
     * @return Response<array{'sizes'?: list<array<string, mixed>>}>
     */
    public function listSessionSandboxSizes(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sizes'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/sandbox/sizes',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_session_sandbox_sizes',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/sessions/{session_id}
     *
     * @return Response<null>
     */
    public function deleteSession(
        string $sessionId,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId),
            [],
            ['X-Device-UUID' => $xDeviceUUID],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_session',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}
     *
     * @return Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}>
     */
    public function getSession(
        string $sessionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * PATCH /v2/harness-runtime/sessions/{session_id}
     *
     * @return Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}, 'outcome'?: string, 'warnings'?: list<string>}>
     */
    public function updateSession(
        string $sessionId,
        PatchSessionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}, 'outcome'?: string, 'warnings'?: list<string>}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_update_session',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/cancel
     *
     * @return Response<array{'outcome': string, 'run_id'?: string}>
     */
    public function cancelSessionTurn(
        string $sessionId,
        CancelSessionTurnRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'outcome': string, 'run_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_cancel_session_turn',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/checkpoints
     *
     * @return Response<array{'checkpoints'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSessionCheckpoints(
        string $sessionId,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoints'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_session_checkpoints',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/checkpoints
     *
     * @return Response<array{'checkpoint'?: array{'checkpoint_id'?: string, 'session_id'?: string, 'status'?: string, 'kind'?: string, 'label'?: string, 'event_id'?: string, 'size_bytes'?: int, 'created_at'?: string, 'error_message'?: string}}>
     */
    public function createSessionCheckpoint(
        string $sessionId,
        CreateCheckpointRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoint'?: array{'checkpoint_id'?: string, 'session_id'?: string, 'status'?: string, 'kind'?: string, 'label'?: string, 'event_id'?: string, 'size_bytes'?: int, 'created_at'?: string, 'error_message'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_checkpoint',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}
     *
     * @return Response<array{'checkpoint_id'?: string, 'deleted'?: bool}>
     */
    public function deleteSessionCheckpoint(
        string $sessionId,
        string $checkpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoint_id'?: string, 'deleted'?: bool}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints/'.Transport::segment($checkpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_session_checkpoint',
            ['session_id' => $sessionId, 'checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}
     *
     * @return Response<array{'checkpoint'?: array{'checkpoint_id'?: string, 'session_id'?: string, 'status'?: string, 'kind'?: string, 'label'?: string, 'event_id'?: string, 'size_bytes'?: int, 'created_at'?: string, 'error_message'?: string}}>
     */
    public function getSessionCheckpoint(
        string $sessionId,
        string $checkpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoint'?: array{'checkpoint_id'?: string, 'session_id'?: string, 'status'?: string, 'kind'?: string, 'label'?: string, 'event_id'?: string, 'size_bytes'?: int, 'created_at'?: string, 'error_message'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints/'.Transport::segment($checkpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_checkpoint',
            ['session_id' => $sessionId, 'checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}/image-messages
     *
     * @param  'vulnerability'|null  $type
     * @return Response<array{'resource'?: array{'kind'?: string, 'session_id'?: string, 'session_name'?: string, 'checkpoint_id'?: string, 'checkpoint_name'?: string, 'image_id'?: string, 'resolution_complete'?: bool, 'vulnerable'?: bool, 'messages'?: list<array<string, mixed>>}}>
     */
    public function getCheckpointImageMessages(
        string $sessionId,
        string $checkpointId,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'kind'?: string, 'session_id'?: string, 'session_name'?: string, 'checkpoint_id'?: string, 'checkpoint_name'?: string, 'image_id'?: string, 'resolution_complete'?: bool, 'vulnerable'?: bool, 'messages'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints/'.Transport::segment($checkpointId).'/image-messages',
            ['type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_checkpoint_image_messages',
            ['session_id' => $sessionId, 'checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}/rollback
     *
     * @return Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}>
     */
    public function revertSessionCheckpoint(
        string $sessionId,
        string $checkpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'session'?: array{'session_id'?: string, 'name'?: string, 'parent_session_id'?: string, 'fork_id'?: string, 'fork_from_checkpoint_id'?: string, 'agent_kind'?: string, 'status'?: string, 'sandbox_id'?: string, 'created_at'?: string, 'last_event_at'?: string, 'keep_warm'?: bool, 'resume_on_topoff'?: bool, 'pause_reason'?: string, 'idle_timeout_seconds'?: int, 'repo_hint'?: string, 'warnings'?: list<string>, 'config_id'?: string, 'openai_session_id'?: string, 'openai_environment_id'?: string, 'region'?: string, 'workspace_id'?: string, 'update'?: array<string, mixed>, 'config_drifted'?: bool, 'config_diff'?: array<string, mixed>, 'manifest'?: array<string, mixed>, 'mutability'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/checkpoints/'.Transport::segment($checkpointId).'/rollback',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_revert_session_checkpoint',
            ['session_id' => $sessionId, 'checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/events
     *
     * @return Response<mixed>
     */
    public function getSessionEvents(
        string $sessionId,
        ?bool $replayOnly = null,
        ?string $replayFrom = null,
        ?string $cursor = null,
        ?string $deviceId = null,
        ?string $lastEventID = null,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/events',
            ['replay_only' => $replayOnly, 'replay_from' => $replayFrom, 'cursor' => $cursor, 'device_id' => $deviceId],
            ['Last-Event-ID' => $lastEventID, 'X-Device-UUID' => $xDeviceUUID],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_events',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/fork
     *
     * @return Response<array{'sessions'?: list<array<string, mixed>>}>
     */
    public function createSessionFork(
        string $sessionId,
        ForkSessionRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/fork',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_fork',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/hitl/{request_id}
     *
     * @return Response<null>
     */
    public function postSessionHitl(
        string $sessionId,
        string $requestId,
        ResolveHitlRequest $body,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/hitl/'.Transport::segment($requestId),
            [],
            ['X-Device-UUID' => $xDeviceUUID],
            $body,
            $options,
            'application/json',
            true,
            'harness_post_session_hitl',
            ['session_id' => $sessionId, 'request_id' => $requestId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/image-messages
     *
     * @param  'vulnerability'|null  $type
     * @return Response<array{'resource'?: array{'kind'?: string, 'session_id'?: string, 'session_name'?: string, 'checkpoint_id'?: string, 'checkpoint_name'?: string, 'image_id'?: string, 'resolution_complete'?: bool, 'vulnerable'?: bool, 'messages'?: list<array<string, mixed>>}}>
     */
    public function getSessionImageMessages(
        string $sessionId,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'kind'?: string, 'session_id'?: string, 'session_name'?: string, 'checkpoint_id'?: string, 'checkpoint_name'?: string, 'image_id'?: string, 'resolution_complete'?: bool, 'vulnerable'?: bool, 'messages'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/image-messages',
            ['type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_image_messages',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/ingress
     *
     * @return Response<array{'ingress_url'?: array{'ingress_url_id'?: string, 'session_id'?: string, 'port'?: int, 'url'?: string, 'state'?: string, 'created_at'?: string}}>
     */
    public function getSessionIngress(
        string $sessionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ingress_url'?: array{'ingress_url_id'?: string, 'session_id'?: string, 'port'?: int, 'url'?: string, 'state'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/ingress',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_ingress',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/input
     *
     * @return Response<array{'run_id'?: string}>
     */
    public function createSessionInput(
        string $sessionId,
        SendInputRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/input',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_input',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/pause
     *
     * @return Response<null>
     */
    public function postSessionPause(
        string $sessionId,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/pause',
            [],
            ['X-Device-UUID' => $xDeviceUUID],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_post_session_pause',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/port-forward/{port}
     *
     * @return Response<mixed>
     */
    public function getSessionPortForward(
        string $sessionId,
        int $port,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/port-forward/'.Transport::segment($port),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_port_forward',
            ['session_id' => $sessionId, 'port' => $port],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/resume
     *
     * @return Response<null>
     */
    public function postSessionResume(
        string $sessionId,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/resume',
            [],
            ['X-Device-UUID' => $xDeviceUUID],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_post_session_resume',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/sandbox/exec
     *
     * @return Response<array{'exit_code'?: int, 'stdout'?: string, 'stderr'?: string, 'duration_ms'?: int}>
     */
    public function postSessionSandboxExec(
        string $sessionId,
        ExecInSandboxRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'exit_code'?: int, 'stdout'?: string, 'stderr'?: string, 'duration_ms'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/sandbox/exec',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_post_session_sandbox_exec',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/sandbox/exec/{exec_id}/stdin
     *
     * @return Response<array{'offset'?: int}>
     */
    public function postSessionSandboxExecStdin(
        string $sessionId,
        string $execId,
        WriteExecStdinRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'offset'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/sandbox/exec/'.Transport::segment($execId).'/stdin',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_post_session_sandbox_exec_stdin',
            ['session_id' => $sessionId, 'exec_id' => $execId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/upgrade
     *
     * @return Response<array{'upgrade'?: array{'upgrade_id'?: string, 'session_id'?: string, 'from_config_id'?: string, 'to_config_id'?: string, 'from_template'?: string, 'to_template'?: string, 'state'?: string, 'error_message'?: string, 'created_at'?: string, 'started_at'?: string, 'finished_at'?: string}}>
     */
    public function createSessionUpgrade(
        string $sessionId,
        StartSessionUpgradeRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'upgrade'?: array{'upgrade_id'?: string, 'session_id'?: string, 'from_config_id'?: string, 'to_config_id'?: string, 'from_template'?: string, 'to_template'?: string, 'state'?: string, 'error_message'?: string, 'created_at'?: string, 'started_at'?: string, 'finished_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/upgrade',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_upgrade',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/upgrades/{upgrade_id}
     *
     * @return Response<array{'upgrade'?: array{'upgrade_id'?: string, 'session_id'?: string, 'from_config_id'?: string, 'to_config_id'?: string, 'from_template'?: string, 'to_template'?: string, 'state'?: string, 'error_message'?: string, 'created_at'?: string, 'started_at'?: string, 'finished_at'?: string}}>
     */
    public function getSessionUpgrade(
        string $sessionId,
        string $upgradeId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'upgrade'?: array{'upgrade_id'?: string, 'session_id'?: string, 'from_config_id'?: string, 'to_config_id'?: string, 'from_template'?: string, 'to_template'?: string, 'state'?: string, 'error_message'?: string, 'created_at'?: string, 'started_at'?: string, 'finished_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/upgrades/'.Transport::segment($upgradeId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_upgrade',
            ['session_id' => $sessionId, 'upgrade_id' => $upgradeId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/workspace/download
     *
     * @return Response<mixed>
     */
    public function getSessionWorkspaceDownload(
        string $sessionId,
        string $path,
        ?bool $asArchive = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/download',
            ['path' => $path, 'as_archive' => $asArchive],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_workspace_download',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers
     *
     * @return Response<array{'transfer_id'?: string, 'direction'?: string, 'status'?: string, 'upload_id'?: string, 'part_size'?: int, 'expires_at'?: string}>
     */
    public function createSessionWorkspaceTransfer(
        string $sessionId,
        CreateSessionWorkspaceTransferRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'direction'?: string, 'status'?: string, 'upload_id'?: string, 'part_size'?: int, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/transfers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_workspace_transfer',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}
     *
     * @return Response<array{'transfer_id'?: string, 'direction'?: string, 'status'?: string, 'bytes_written'?: int, 'sha256'?: string, 'download_url'?: string, 'expires_at'?: string, 'error_message'?: string}>
     */
    public function getSessionWorkspaceTransfer(
        string $sessionId,
        string $transferId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'direction'?: string, 'status'?: string, 'bytes_written'?: int, 'sha256'?: string, 'download_url'?: string, 'expires_at'?: string, 'error_message'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/transfers/'.Transport::segment($transferId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_session_workspace_transfer',
            ['session_id' => $sessionId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/cancel
     *
     * @return Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}>
     */
    public function cancelSessionWorkspaceTransfer(
        string $sessionId,
        string $transferId,
        CancelSessionWorkspaceTransferRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/transfers/'.Transport::segment($transferId).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_cancel_session_workspace_transfer',
            ['session_id' => $sessionId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/commit
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string, 'size_bytes'?: int}>
     */
    public function commitSessionWorkspaceTransfer(
        string $sessionId,
        string $transferId,
        CommitSessionWorkspaceTransferRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string, 'size_bytes'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/transfers/'.Transport::segment($transferId).'/commit',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_commit_session_workspace_transfer',
            ['session_id' => $sessionId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/part-upload-urls
     *
     * @return Response<array{'transfer_id'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}>
     */
    public function createSessionWorkspacePartUploadUrls(
        string $sessionId,
        string $transferId,
        CreateSessionWorkspacePartUploadUrlsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/transfers/'.Transport::segment($transferId).'/part-upload-urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_session_workspace_part_upload_urls',
            ['session_id' => $sessionId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/sessions/{session_id}/workspace/upload
     *
     * @return Response<array{'path'?: string, 'bytes_written'?: int}>
     */
    public function createSessionWorkspaceUpload(
        string $sessionId,
        string $path,
        string|StreamInterface $body,
        ?bool $isArchive = null,
        ?string $xContentSha256 = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'path'?: string, 'bytes_written'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/sessions/'.Transport::segment($sessionId).'/workspace/upload',
            ['path' => $path, 'is_archive' => $isArchive],
            ['X-Content-Sha256' => $xContentSha256],
            $body,
            $options,
            'application/octet-stream',
            true,
            'harness_create_session_workspace_upload',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/templates
     *
     * @return Response<array{'templates'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listTemplates(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'templates'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_templates',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/templates
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function createTemplate(
        CreateTemplateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_template',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/templates/{template_id}
     *
     * @return Response<array{'template_id'?: string, 'deleted'?: bool}>
     */
    public function deleteTemplate(
        string $templateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template_id'?: string, 'deleted'?: bool}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates/'.Transport::segment($templateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/templates/{template_id}
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function getTemplate(
        string $templateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates/'.Transport::segment($templateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * PUT /v2/harness-runtime/templates/{template_id}
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function updateTemplate(
        string $templateId,
        UpdateTemplateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates/'.Transport::segment($templateId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_update_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/templates/{template_id}/builds
     *
     * @return Response<array{'builds'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listTemplateBuilds(
        string $templateId,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'builds'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates/'.Transport::segment($templateId).'/builds',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_template_builds',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/templates/{template_id}/builds/{build_id}
     *
     * @return Response<array{'build'?: array{'build_id': string, 'template_id'?: string, 'name'?: string, 'spec'?: array<string, mixed>, 'status': string, 'error'?: string, 'created_at': string, 'updated_at': string}}>
     */
    public function getTemplateBuild(
        string $templateId,
        string $buildId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'build'?: array{'build_id': string, 'template_id'?: string, 'name'?: string, 'spec'?: array<string, mixed>, 'status': string, 'error'?: string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/templates/'.Transport::segment($templateId).'/builds/'.Transport::segment($buildId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_template_build',
            ['template_id' => $templateId, 'build_id' => $buildId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers
     *
     * @param  'webhook'|'cron'|null  $kind
     * @param  'active'|'paused'|null  $status
     * @return Response<array{'triggers'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listTriggers(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $kind = null,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'triggers'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'kind' => $kind, 'status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_triggers',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/triggers
     *
     * @return Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}, 'webhook_secret'?: string}>
     */
    public function createTrigger(
        CreateTriggerRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}, 'webhook_secret'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_trigger',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers/by-session/{session_id}
     *
     * @return Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getTriggerBySession(
        string $sessionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/by-session/'.Transport::segment($sessionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_trigger_by_session',
            ['session_id' => $sessionId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers/reusable-sessions
     *
     * @return Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listReusableSessions(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/reusable-sessions',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_reusable_sessions',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/triggers/{trigger_id}
     *
     * @return Response<null>
     */
    public function deleteTrigger(
        string $triggerId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_trigger',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers/{trigger_id}
     *
     * @return Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getTrigger(
        string $triggerId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_trigger',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * PATCH /v2/harness-runtime/triggers/{trigger_id}
     *
     * @return Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function updateTrigger(
        string $triggerId,
        UpdateTriggerRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'trigger_id'?: string, 'kind'?: string, 'name'?: string, 'status'?: string, 'session_mode'?: string, 'agent_kind'?: string, 'prompt_template'?: string, 'output'?: array<string, mixed>, 'session_template'?: string, 'bound_session_id'?: string, 'webhook'?: array<string, mixed>, 'cron'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'harness_update_trigger',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers/{trigger_id}/executions
     *
     * @param  'pending'|'running'|'succeeded'|'failed'|null  $status
     * @return Response<array{'executions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listTriggerExecutions(
        string $triggerId,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'executions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId).'/executions',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_trigger_executions',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/triggers/{trigger_id}/executions/{execution_id}
     *
     * @return Response<array{'execution'?: array{'execution_id'?: string, 'trigger_id'?: string, 'status'?: string, 'session_id'?: string, 'run_id'?: string, 'status_reason'?: string, 'status_message'?: string, 'failure_reason'?: string, 'created_at'?: string, 'updated_at'?: string, 'payload'?: string, 'output_text'?: string, 'output_truncated'?: bool}}>
     */
    public function getTriggerExecution(
        string $triggerId,
        string $executionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'execution'?: array{'execution_id'?: string, 'trigger_id'?: string, 'status'?: string, 'session_id'?: string, 'run_id'?: string, 'status_reason'?: string, 'status_message'?: string, 'failure_reason'?: string, 'created_at'?: string, 'updated_at'?: string, 'payload'?: string, 'output_text'?: string, 'output_truncated'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId).'/executions/'.Transport::segment($executionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_trigger_execution',
            ['trigger_id' => $triggerId, 'execution_id' => $executionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/triggers/{trigger_id}/executions/{execution_id}/cancel
     *
     * @return Response<array{'execution'?: array{'execution_id'?: string, 'trigger_id'?: string, 'status'?: string, 'session_id'?: string, 'run_id'?: string, 'status_reason'?: string, 'status_message'?: string, 'failure_reason'?: string, 'created_at'?: string, 'updated_at'?: string, 'payload'?: string, 'output_text'?: string, 'output_truncated'?: bool}}>
     */
    public function cancelTriggerExecution(
        string $triggerId,
        string $executionId,
        ?bool $force = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'execution'?: array{'execution_id'?: string, 'trigger_id'?: string, 'status'?: string, 'session_id'?: string, 'run_id'?: string, 'status_reason'?: string, 'status_message'?: string, 'failure_reason'?: string, 'created_at'?: string, 'updated_at'?: string, 'payload'?: string, 'output_text'?: string, 'output_truncated'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId).'/executions/'.Transport::segment($executionId).'/cancel',
            ['force' => $force],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_cancel_trigger_execution',
            ['trigger_id' => $triggerId, 'execution_id' => $executionId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/triggers/{trigger_id}/rotate-secret
     *
     * @return Response<array{'webhook_secret'?: string, 'previous_secret_expires_at'?: string, 'previous_secret_revoked'?: bool}>
     */
    public function postTriggerRotateSecret(
        string $triggerId,
        ?int $gracePeriodSeconds = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'webhook_secret'?: string, 'previous_secret_expires_at'?: string, 'previous_secret_revoked'?: bool}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId).'/rotate-secret',
            ['grace_period_seconds' => $gracePeriodSeconds],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_post_trigger_rotate_secret',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/triggers/{trigger_id}/webhook
     *
     * @return Response<array{'execution_id'?: string}>
     */
    public function postTriggerWebhook(
        string $triggerId,
        string|StreamInterface $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'execution_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/triggers/'.Transport::segment($triggerId).'/webhook',
            [],
            [],
            $body,
            $options,
            'application/octet-stream',
            false,
            'harness_post_trigger_webhook',
            ['trigger_id' => $triggerId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/webhook-providers
     *
     * @return Response<array{'providers'?: list<array<string, mixed>>}>
     */
    public function listWebhookProviders(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'providers'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/webhook-providers',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_webhook_providers',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/workspaces
     *
     * @param  'AVAILABLE'|'ATTACHING'|'ATTACHED'|'RELEASING'|'FAILED'|'DELETING'|null  $state
     * @return Response<array{'workspaces'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listWorkspaces(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $state = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspaces'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/workspaces',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'state' => $state],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_list_workspaces',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/harness-runtime/workspaces
     *
     * @return Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'state': string, 'attached_session_id'?: string, 'size_limit_gib': int, 'bytes_used': int, 'last_saved_at'?: string, 'created_at': string, 'updated_at': string, 'created_by': string, 'updated_by': string}}>
     */
    public function createWorkspace(
        CreateWorkspaceRequest $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'state': string, 'attached_session_id'?: string, 'size_limit_gib': int, 'bytes_used': int, 'last_saved_at'?: string, 'created_at': string, 'updated_at': string, 'created_by': string, 'updated_by': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/harness-runtime/workspaces',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'harness_create_workspace',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/harness-runtime/workspaces/{workspace_id}
     *
     * @return Response<null>
     */
    public function deleteWorkspace(
        string $workspaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/harness-runtime/workspaces/'.Transport::segment($workspaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_delete_workspace',
            ['workspace_id' => $workspaceId],
        );

        return $response;
    }

    /**
     * GET /v2/harness-runtime/workspaces/{workspace_id}
     *
     * @return Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'state': string, 'attached_session_id'?: string, 'size_limit_gib': int, 'bytes_used': int, 'last_saved_at'?: string, 'created_at': string, 'updated_at': string, 'created_by': string, 'updated_by': string}}>
     */
    public function getWorkspace(
        string $workspaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'state': string, 'attached_session_id'?: string, 'size_limit_gib': int, 'bytes_used': int, 'last_saved_at'?: string, 'created_at': string, 'updated_at': string, 'created_by': string, 'updated_by': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/harness-runtime/workspaces/'.Transport::segment($workspaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'harness_get_workspace',
            ['workspace_id' => $workspaceId],
        );

        return $response;
    }
}
