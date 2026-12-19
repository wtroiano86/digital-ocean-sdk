<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Connections\ConnectionAuthorizationComplete;
use WTroiano\DigitalOcean\Requests\Connections\ConnectionCreate;
use WTroiano\DigitalOcean\Requests\Connections\ConnectionUpdate;
use WTroiano\DigitalOcean\Requests\Connections\RestartRequest;
use WTroiano\DigitalOcean\Requests\Connections\RunAuthorizationStartRequest;

final readonly class Connections
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/connections
     *
     * @param  'pending'|'active'|'expired'|null  $status
     * @param  'created_at'|'provider'|'user_id'|'status'|null  $sort
     * @param  'asc'|'desc'|null  $sortDirection
     * @return Response<array{'connections'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function list(
        ?string $provider = null,
        ?string $userId = null,
        ?string $status = null,
        ?string $addableForActorId = null,
        ?string $sort = null,
        ?string $sortDirection = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connections'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections',
            ['provider' => $provider, 'user_id' => $userId, 'status' => $status, 'addable_for_actor_id' => $addableForActorId, 'sort' => $sort, 'sort_direction' => $sortDirection, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'connections_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/connections
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}>
     */
    public function create(
        ConnectionCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'connections_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/connections/{id}
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}}>
     */
    public function delete(
        string $id,
        ?bool $force = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id),
            ['force' => $force],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'connections_delete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/connections/{id}
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null, 'required_parameters'?: list<array<string, mixed>>}>
     */
    public function get(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null, 'required_parameters'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'connections_get',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PATCH /v2/action-gateway/connections/{id}
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'token_health'?: string, 'checked_at'?: string|null}>
     */
    public function patch(
        string $id,
        ConnectionUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'token_health'?: string, 'checked_at'?: string|null}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'connections_patch',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/connections/{id}/authorization/complete
     *
     * @return Response<array{'connection': array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}}>
     */
    public function runAuthorizationComplete(
        string $id,
        ConnectionAuthorizationComplete $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection': array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id).'/authorization/complete',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'connections_run_authorization_complete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/connections/{id}/authorization/start
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}>
     */
    public function runAuthorizationStart(
        string $id,
        RunAuthorizationStartRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id).'/authorization/start',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'connections_run_authorization_start',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/connections/{id}/reconnect
     *
     * @return Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}>
     */
    public function restart(
        string $id,
        RestartRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'connection'?: array{'id'?: string, 'provider'?: string, 'provider_display_name'?: string, 'user_id'?: string, 'status'?: string, 'created_at'?: string|null, 'updated_at'?: string|null, 'revoked_at'?: string|null, 'connection_parameters'?: array<string, mixed>|null, 'credential_kind'?: string, 'credential_id'?: string, 'deletion_protected'?: bool, 'reusable_by_team'?: bool, 'source_connection_id'?: string, 'is_default'?: bool, 'name'?: string, 'provider_data'?: array<string, mixed>, 'network'?: array<string, mixed>|null, 'oauth'?: array<string, mixed>, 'api_key'?: array<string, mixed>, 'scopes'?: list<string>, 'granted_at'?: string|null, 'owning_user_id'?: string}, 'authorization'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/connections/'.Transport::segment($id).'/reconnect',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'connections_restart',
            ['id' => $id],
        );

        return $response;
    }
}
