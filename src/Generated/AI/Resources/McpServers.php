<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\McpServers\McpServerCreate;
use WTroiano\DigitalOcean\Requests\McpServers\McpServerOpenapiUpsert;
use WTroiano\DigitalOcean\Requests\McpServers\McpServerResync;
use WTroiano\DigitalOcean\Requests\McpServers\McpServerToolsUpdate;
use WTroiano\DigitalOcean\Requests\McpServers\McpServerUpdate;

final readonly class McpServers
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/mcp-servers
     *
     * @return Response<array{'mcpServers'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServers'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'mcpServers_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/mcp-servers
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}>
     */
    public function create(
        McpServerCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'mcpServers_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/mcp-servers/{server_ref}
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}>
     */
    public function delete(
        string $serverRef,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'mcpServers_delete',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/mcp-servers/{server_ref}
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}>
     */
    public function get(
        string $serverRef,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'mcpServers_get',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * PATCH /v2/action-gateway/mcp-servers/{server_ref}
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}>
     */
    public function patch(
        string $serverRef,
        McpServerUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'mcpServers_patch',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * PUT /v2/action-gateway/mcp-servers/{server_ref}/openapi
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}, 'tools'?: list<array<string, mixed>>}>
     */
    public function updateOpenapi(
        string $serverRef,
        McpServerOpenapiUpsert $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}, 'tools'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef).'/openapi',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'mcpServers_update_openapi',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/mcp-servers/{server_ref}/resync
     *
     * @return Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}, 'tools'?: list<array<string, mixed>>, 'pending'?: bool, 'authorization'?: array<string, mixed>|null, 'reconnect_connection_id'?: string}>
     */
    public function runResync(
        string $serverRef,
        McpServerResync $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'mcpServer'?: array{'serverRef'?: string, 'endpoint'?: string, 'transport'?: string, 'credentialRefSource'?: string, 'credentialRef'?: string, 'syncStatus'?: string, 'syncError'?: string, 'lastSyncedAt'?: string, 'protocolVersion'?: string, 'toolCount'?: int, 'createdAt'?: string, 'updatedAt'?: string, 'description'?: string, 'oauth_authorize_url'?: string, 'oauth_scopes'?: list<string>, 'oauth_authorization_ttl_seconds'?: string, 'network'?: array<string, mixed>|null, 'scope'?: string, 'credential_id'?: string, 'access_mode'?: string, 'discoveries_per_minute'?: int}, 'tools'?: list<array<string, mixed>>, 'pending'?: bool, 'authorization'?: array<string, mixed>|null, 'reconnect_connection_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef).'/resync',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'mcpServers_run_resync',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/mcp-servers/{server_ref}/tools
     *
     * @return Response<array{'tools'?: list<array<string, mixed>>}>
     */
    public function listTools(
        string $serverRef,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tools'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef).'/tools',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'mcpServers_list_tools',
            ['server_ref' => $serverRef],
        );

        return $response;
    }

    /**
     * PUT /v2/action-gateway/mcp-servers/{server_ref}/tools
     *
     * @return Response<array{'tools'?: list<array<string, mixed>>}>
     */
    public function updateTools(
        string $serverRef,
        McpServerToolsUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tools'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/action-gateway/mcp-servers/'.Transport::segment($serverRef).'/tools',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'mcpServers_update_tools',
            ['server_ref' => $serverRef],
        );

        return $response;
    }
}
