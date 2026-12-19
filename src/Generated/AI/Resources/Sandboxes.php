<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Sandboxes\CancelSessionTurnRequest;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileDownload;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileMakeDirectory;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileMove;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileRemove;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileTransferCancel;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileUpload;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileUploadCommit;
use WTroiano\DigitalOcean\Requests\Sandboxes\FileUploadPartUrls;
use WTroiano\DigitalOcean\Requests\Sandboxes\ResolveHitlRequest;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxCommandSignalRequest;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxCommandStart;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxCommandStdin;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxCreate;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxExecResize;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxExecStart;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxExecStdin;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxFork;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxRollback;
use WTroiano\DigitalOcean\Requests\Sandboxes\SandboxUpdate;
use WTroiano\DigitalOcean\Requests\Sandboxes\SendInputRequest;
use WTroiano\DigitalOcean\Requests\Sandboxes\SnapshotCreate;
use WTroiano\DigitalOcean\Requests\Sandboxes\TemplateCreate;
use WTroiano\DigitalOcean\Requests\Sandboxes\TemplateUpdate;
use WTroiano\DigitalOcean\Requests\Sandboxes\WorkspaceCreate;

final readonly class Sandboxes
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/sandboxes
     *
     * @param  'SANDBOX_STATE_UNSPECIFIED'|'SANDBOX_STATE_RUNNING'|'SANDBOX_STATE_PAUSED'|'SANDBOX_STATE_CREATING'|null  $state
     * @return Response<array{'sandboxes'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function list(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $state = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandboxes'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'state' => $state],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function create(
        SandboxCreate $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/snapshots
     *
     * @return Response<array{'snapshots'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSnapshots(
        ?string $sandboxId = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshots'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/snapshots',
            ['sandbox_id' => $sandboxId, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_snapshots',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/sandboxes/snapshots/{snapshot_id}
     *
     * @return Response<null>
     */
    public function deleteSnapshot(
        string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/sandboxes/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_delete_snapshot',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/snapshots/{snapshot_id}
     *
     * @return Response<array{'snapshot'?: array{'snapshot_id': string, 'sandbox_id': string, 'name'?: string, 'state': string, 'size_bytes'?: string, 'created_at': string, 'error_message'?: string, 'ttl'?: string}}>
     */
    public function getSnapshot(
        string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'snapshot_id': string, 'sandbox_id': string, 'name'?: string, 'state': string, 'size_bytes'?: string, 'created_at': string, 'error_message'?: string, 'ttl'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_snapshot',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/templates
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
            'https://api.digitalocean.com'.'/v2/sandboxes/templates',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_templates',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/templates
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function createTemplate(
        TemplateCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/templates',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create_template',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/sandboxes/templates/{template_id}
     *
     * @return Response<null>
     */
    public function deleteTemplate(
        string $templateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/sandboxes/templates/'.Transport::segment($templateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_delete_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/templates/{template_id}
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getTemplate(
        string $templateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/templates/'.Transport::segment($templateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * PUT /v2/sandboxes/templates/{template_id}
     *
     * @return Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function updateTemplate(
        string $templateId,
        TemplateUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'template'?: array{'template_id': string, 'name': string, 'spec'?: array<string, mixed>, 'status': string, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/sandboxes/templates/'.Transport::segment($templateId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_update_template',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/templates/{template_id}/builds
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
            'https://api.digitalocean.com'.'/v2/sandboxes/templates/'.Transport::segment($templateId).'/builds',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_template_builds',
            ['template_id' => $templateId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/templates/{template_id}/builds/{build_id}
     *
     * @return Response<array{'build'?: array{'build_id': string, 'template_id': string, 'name'?: string, 'spec'?: array<string, mixed>, 'status': string, 'error'?: string, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getTemplateBuild(
        string $templateId,
        string $buildId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'build'?: array{'build_id': string, 'template_id': string, 'name'?: string, 'spec'?: array<string, mixed>, 'status': string, 'error'?: string, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/templates/'.Transport::segment($templateId).'/builds/'.Transport::segment($buildId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_template_build',
            ['template_id' => $templateId, 'build_id' => $buildId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/workspaces
     *
     * @param  'WORKSPACE_STATE_UNSPECIFIED'|'WORKSPACE_STATE_CREATING'|'WORKSPACE_STATE_AVAILABLE'|'WORKSPACE_STATE_ATTACHING'|'WORKSPACE_STATE_ATTACHED'|'WORKSPACE_STATE_RELEASING'|'WORKSPACE_STATE_DELETING'|'WORKSPACE_STATE_FAILED'|null  $state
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
            'https://api.digitalocean.com'.'/v2/sandboxes/workspaces',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'state' => $state],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_workspaces',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/workspaces
     *
     * @return Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'size_limit_gib': int, 'state': string, 'attached_sandbox_id'?: string, 'last_saved_at'?: string, 'created_at': string}}>
     */
    public function createWorkspace(
        WorkspaceCreate $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'size_limit_gib': int, 'state': string, 'attached_sandbox_id'?: string, 'last_saved_at'?: string, 'created_at': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/workspaces',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create_workspace',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/sandboxes/workspaces/{workspace_id}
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
            'https://api.digitalocean.com'.'/v2/sandboxes/workspaces/'.Transport::segment($workspaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_delete_workspace',
            ['workspace_id' => $workspaceId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/workspaces/{workspace_id}
     *
     * @return Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'size_limit_gib': int, 'state': string, 'attached_sandbox_id'?: string, 'last_saved_at'?: string, 'created_at': string}}>
     */
    public function getWorkspace(
        string $workspaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'workspace'?: array{'workspace_id': string, 'name'?: string, 'size_limit_gib': int, 'state': string, 'attached_sandbox_id'?: string, 'last_saved_at'?: string, 'created_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/workspaces/'.Transport::segment($workspaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_workspace',
            ['workspace_id' => $workspaceId],
        );

        return $response;
    }

    /**
     * DELETE /v2/sandboxes/{sandbox_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_delete',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function get(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * PATCH /v2/sandboxes/{sandbox_id}
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function update(
        string $sandboxId,
        SandboxUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_update',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/agent/approvals/{request_id}
     *
     * @return Response<null>
     */
    public function postAgentApprovals(
        string $sandboxId,
        string $requestId,
        ResolveHitlRequest $body,
        ?string $xDeviceUUID = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/agent/approvals/'.Transport::segment($requestId),
            [],
            ['X-Device-UUID' => $xDeviceUUID],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_agent_approvals',
            ['sandbox_id' => $sandboxId, 'request_id' => $requestId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/agent/cancel
     *
     * @return Response<array{'outcome': string, 'run_id'?: string}>
     */
    public function postAgentCancel(
        string $sandboxId,
        CancelSessionTurnRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'outcome': string, 'run_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/agent/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_agent_cancel',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/agent/events
     *
     * @return Response<mixed>
     */
    public function getAgentEvents(
        string $sandboxId,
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
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/agent/events',
            ['replay_only' => $replayOnly, 'replay_from' => $replayFrom, 'cursor' => $cursor, 'device_id' => $deviceId],
            ['Last-Event-ID' => $lastEventID, 'X-Device-UUID' => $xDeviceUUID],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_agent_events',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/agent/runs
     *
     * @return Response<array{'run_id'?: string}>
     */
    public function postAgentRuns(
        string $sandboxId,
        SendInputRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/agent/runs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_agent_runs',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/commands
     *
     * @return Response<array{'commands'?: list<array<string, mixed>>}>
     */
    public function listCommands(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'commands'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/commands',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_commands',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/commands
     *
     * @return Response<array{'pid'?: int, 'stdout'?: string, 'stderr'?: string, 'exit_code'?: int, 'timed_out'?: bool, 'stdout_truncated'?: bool, 'stderr_truncated'?: bool}>
     */
    public function createCommand(
        string $sandboxId,
        SandboxCommandStart $body,
        ?bool $wait = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'pid'?: int, 'stdout'?: string, 'stderr'?: string, 'exit_code'?: int, 'timed_out'?: bool, 'stdout_truncated'?: bool, 'stderr_truncated'?: bool}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/commands',
            ['wait' => $wait],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create_command',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/commands/{pid}/signal
     *
     * @return Response<array<string, mixed>>
     */
    public function postCommandsSignal(
        string $sandboxId,
        int $pid,
        SandboxCommandSignalRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/commands/'.Transport::segment($pid).'/signal',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_commands_signal',
            ['sandbox_id' => $sandboxId, 'pid' => $pid],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/commands/{pid}/stdin
     *
     * @return Response<array<string, mixed>>
     */
    public function postCommandsStdin(
        string $sandboxId,
        int $pid,
        SandboxCommandStdin $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/commands/'.Transport::segment($pid).'/stdin',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_commands_stdin',
            ['sandbox_id' => $sandboxId, 'pid' => $pid],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/commands/{pid}/stream
     *
     * @return Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}>
     */
    public function getCommandsStream(
        string $sandboxId,
        int $pid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/commands/'.Transport::segment($pid).'/stream',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_commands_stream',
            ['sandbox_id' => $sandboxId, 'pid' => $pid],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/exec
     *
     * @return Response<array{'execs'?: list<array<string, mixed>>}>
     */
    public function listExecs(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'execs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_execs',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/exec
     *
     * @return Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}>
     */
    public function createExec(
        string $sandboxId,
        SandboxExecStart $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create_exec',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/kill
     *
     * @return Response<array<string, mixed>>
     */
    public function postExecKill(
        string $sandboxId,
        string $execId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec/'.Transport::segment($execId).'/kill',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_post_exec_kill',
            ['sandbox_id' => $sandboxId, 'exec_id' => $execId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/resize
     *
     * @return Response<array<string, mixed>>
     */
    public function postExecResize(
        string $sandboxId,
        string $execId,
        SandboxExecResize $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec/'.Transport::segment($execId).'/resize',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_exec_resize',
            ['sandbox_id' => $sandboxId, 'exec_id' => $execId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/stdin
     *
     * @return Response<array{'offset'?: string}>
     */
    public function postExecStdin(
        string $sandboxId,
        string $execId,
        SandboxExecStdin $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'offset'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec/'.Transport::segment($execId).'/stdin',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_exec_stdin',
            ['sandbox_id' => $sandboxId, 'exec_id' => $execId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/exec/{exec_id}/stream
     *
     * @return Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}>
     */
    public function getExecStream(
        string $sandboxId,
        string $execId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'result'?: array{'started'?: array<string, mixed>, 'stdout'?: string, 'stderr'?: string, 'exit'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/exec/'.Transport::segment($execId).'/stream',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_exec_stream',
            ['sandbox_id' => $sandboxId, 'exec_id' => $execId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/download
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string}>
     */
    public function postFilesDownload(
        string $sandboxId,
        FileDownload $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/download',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_download',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/download/{transfer_id}
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string, 'bytes_written'?: string, 'sha256'?: string, 'download_url'?: string, 'expires_at'?: string, 'error_message'?: string}>
     */
    public function getFilesDownload(
        string $sandboxId,
        string $transferId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string, 'bytes_written'?: string, 'sha256'?: string, 'download_url'?: string, 'expires_at'?: string, 'error_message'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/download/'.Transport::segment($transferId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_files_download',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/download/{transfer_id}/cancel
     *
     * @return Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}>
     */
    public function postFilesDownloadCancel(
        string $sandboxId,
        string $transferId,
        FileTransferCancel|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/download/'.Transport::segment($transferId).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_download_cancel',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/exists
     *
     * @return Response<array{'exists'?: bool}>
     */
    public function getFilesExists(
        string $sandboxId,
        string $path,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'exists'?: bool}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/exists',
            ['path' => $path],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_files_exists',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/info
     *
     * @return Response<array{'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}>
     */
    public function getFileInfo(
        string $sandboxId,
        string $path,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/info',
            ['path' => $path],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_file_info',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/list
     *
     * @return Response<array{'entries'?: list<array<string, mixed>>}>
     */
    public function listFiles(
        string $sandboxId,
        string $path,
        ?int $depth = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'entries'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/list',
            ['path' => $path, 'depth' => $depth],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_list_files',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/make-directory
     *
     * @return Response<array{'created'?: bool, 'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}>
     */
    public function postFilesMakeDirectory(
        string $sandboxId,
        FileMakeDirectory $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'created'?: bool, 'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/make-directory',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_make_directory',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/move
     *
     * @return Response<array{'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}>
     */
    public function postFilesMove(
        string $sandboxId,
        FileMove $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'entry'?: array{'name'?: string, 'type'?: string, 'path'?: string, 'size'?: string, 'mode'?: int, 'permissions'?: string, 'owner'?: string, 'group'?: string, 'modified_time'?: string, 'symlink_target'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/move',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_move',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/remove
     *
     * @return Response<array<string, mixed>>
     */
    public function postFilesRemove(
        string $sandboxId,
        FileRemove $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/remove',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_remove',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/upload
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string, 'part_size'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}>
     */
    public function postFilesUpload(
        string $sandboxId,
        FileUpload $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string, 'part_size'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/upload',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_upload',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string, 'bytes_written'?: string, 'sha256'?: string, 'error_message'?: string}>
     */
    public function getFilesUpload(
        string $sandboxId,
        string $transferId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string, 'bytes_written'?: string, 'sha256'?: string, 'error_message'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/upload/'.Transport::segment($transferId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_files_upload',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/cancel
     *
     * @return Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}>
     */
    public function postFilesUploadCancel(
        string $sandboxId,
        string $transferId,
        FileTransferCancel|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'aborted'?: bool, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/upload/'.Transport::segment($transferId).'/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_upload_cancel',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/commit
     *
     * @return Response<array{'transfer_id'?: string, 'status'?: string, 'size_bytes'?: string}>
     */
    public function postFilesUploadCommit(
        string $sandboxId,
        string $transferId,
        FileUploadCommit|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'status'?: string, 'size_bytes'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/upload/'.Transport::segment($transferId).'/commit',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_upload_commit',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/part-upload-urls
     *
     * @return Response<array{'transfer_id'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}>
     */
    public function postFilesUploadPartUploadUrls(
        string $sandboxId,
        string $transferId,
        FileUploadPartUrls $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: string, 'part_urls'?: list<array<string, mixed>>, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/upload/'.Transport::segment($transferId).'/part-upload-urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_files_upload_part_upload_urls',
            ['sandbox_id' => $sandboxId, 'transfer_id' => $transferId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/files/watch
     *
     * @return Response<array{'result'?: array{'started'?: array<string, mixed>, 'change'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}>
     */
    public function getFilesWatch(
        string $sandboxId,
        string $path,
        ?bool $recursive = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'result'?: array{'started'?: array<string, mixed>, 'change'?: array<string, mixed>, 'keepalive'?: array<string, mixed>}, 'error'?: array{'grpc_code'?: int, 'http_code'?: int, 'message'?: string, 'http_status'?: string, 'details'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/files/watch',
            ['path' => $path, 'recursive' => $recursive],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_files_watch',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/fork
     *
     * @return Response<array{'forks'?: list<array<string, mixed>>}>
     */
    public function postFork(
        string $sandboxId,
        SandboxFork $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'forks'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/fork',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_fork',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * GET /v2/sandboxes/{sandbox_id}/ingress
     *
     * @return Response<array{'ingress_url'?: array{'ingress_url_id'?: string, 'sandbox_id'?: string, 'port'?: int, 'url'?: string, 'state'?: string, 'created_at'?: string}}>
     */
    public function getIngress(
        string $sandboxId,
        int $port,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ingress_url'?: array{'ingress_url_id'?: string, 'sandbox_id'?: string, 'port'?: int, 'url'?: string, 'state'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/ingress',
            ['port' => $port],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_get_ingress',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/pause
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function postPause(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/pause',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_post_pause',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/resume
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function postResume(
        string $sandboxId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/resume',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sandboxes_post_resume',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/rollback
     *
     * @return Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}>
     */
    public function postRollback(
        string $sandboxId,
        SandboxRollback $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sandbox'?: array{'sandbox_id': string, 'template': string, 'state': string, 'size_slug'?: string, 'created_at': string, 'workspace_id'?: string, 'restored_from_snapshot_id'?: string, 'ingress_ports'?: list<int>, 'max_timeout_seconds'?: int, 'expires_at'?: string, 'agent'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/rollback',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_post_rollback',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }

    /**
     * POST /v2/sandboxes/{sandbox_id}/snapshots
     *
     * @return Response<array{'snapshot'?: array{'snapshot_id': string, 'sandbox_id': string, 'name'?: string, 'state': string, 'size_bytes'?: string, 'created_at': string, 'error_message'?: string, 'ttl'?: string}}>
     */
    public function createSnapshot(
        string $sandboxId,
        SnapshotCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'snapshot_id': string, 'sandbox_id': string, 'name'?: string, 'state': string, 'size_bytes'?: string, 'created_at': string, 'error_message'?: string, 'ttl'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/sandboxes/'.Transport::segment($sandboxId).'/snapshots',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sandboxes_create_snapshot',
            ['sandbox_id' => $sandboxId],
        );

        return $response;
    }
}
