<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Endpoints\EndpointCreate;
use WTroiano\DigitalOcean\Requests\Endpoints\EndpointPatch;

final readonly class Endpoints
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/endpoints
     *
     * @return Response<array{'endpoints': list<array<string, mixed>>, 'next_page_token': string}>
     */
    public function list(
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $name = null,
        ?string $actorId = null,
        ?bool $defaultOnly = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoints': list<array<string, mixed>>, 'next_page_token': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints',
            ['page_size' => $pageSize, 'page_token' => $pageToken, 'name' => $name, 'actor_id' => $actorId, 'default_only' => $defaultOnly],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpoints_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/endpoints
     *
     * @return Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}>
     */
    public function create(
        EndpointCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'endpoints_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/endpoints/search
     *
     * @return Response<array{'endpoints': list<array<string, mixed>>, 'next_page_token': string}>
     */
    public function listSearch(
        string $query,
        ?string $actorId = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoints': list<array<string, mixed>>, 'next_page_token': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/search',
            ['query' => $query, 'actor_id' => $actorId, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpoints_list_search',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/endpoints/{endpoint_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $endpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpoints_delete',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/endpoints/{endpoint_id}
     *
     * @return Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}>
     */
    public function get(
        string $endpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpoints_get',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }

    /**
     * PATCH /v2/action-gateway/endpoints/{endpoint_id}
     *
     * @return Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}>
     */
    public function patch(
        string $endpointId,
        EndpointPatch $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'endpoints_patch',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }
}
