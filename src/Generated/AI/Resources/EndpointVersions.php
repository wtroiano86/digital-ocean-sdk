<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\EndpointVersions\EndpointPromotion;
use WTroiano\DigitalOcean\Requests\EndpointVersions\EndpointVersionSpec;

final readonly class EndpointVersions
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /v2/action-gateway/endpoint-versions/{version_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $versionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoint-versions/'.Transport::segment($versionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpointVersions_delete',
            ['version_id' => $versionId],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/endpoint-versions/{version_id}
     *
     * @return Response<array{'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}>
     */
    public function get(
        string $versionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoint-versions/'.Transport::segment($versionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpointVersions_get',
            ['version_id' => $versionId],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/endpoints/{endpoint_id}/versions
     *
     * @return Response<array{'versions': list<array<string, mixed>>, 'next_page_token': string}>
     */
    public function list(
        string $endpointId,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'versions': list<array<string, mixed>>, 'next_page_token': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId).'/versions',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'endpointVersions_list',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/endpoints/{endpoint_id}/versions
     *
     * @return Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}>
     */
    public function create(
        string $endpointId,
        EndpointVersionSpec $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId).'/versions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'endpointVersions_create',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/endpoints/{endpoint_id}/versions:promote
     *
     * @return Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}>
     */
    public function createPromotion(
        string $endpointId,
        EndpointPromotion $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint': array{'id': string, 'name': string, 'actor_id': string, 'is_default'?: bool, 'head_version'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null, 'logs_locked'?: bool, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'version': array{'id': string, 'endpoint_id': string, 'version_number': int, 'promoted_from_version_number'?: int, 'name': string, 'actor_id': string, 'connection_selection'?: string, 'additional_connection_ids'?: list<string>, 'selected_connection_ids'?: list<string>, 'connection_access_contract_version'?: int, 'policy': array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'mcp_url'?: string, 'created_at': string, 'updated_at': string}, 'mcp_url': string, 'version_mcp_url': string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/endpoints/'.Transport::segment($endpointId).'/versions:promote',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'endpointVersions_create_promotion',
            ['endpoint_id' => $endpointId],
        );

        return $response;
    }
}
