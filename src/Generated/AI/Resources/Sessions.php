<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Sessions\SessionCreate;

final readonly class Sessions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/sessions
     *
     * @return Response<array{'sessions'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function list(
        ?string $endUserId = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/sessions',
            ['end_user_id' => $endUserId, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sessions_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/sessions
     *
     * @return Response<array{'session'?: array{'endpoint_id'?: string, 'endpoint_version_id'?: string, 'version_number'?: int, 'sessionUrn'?: string, 'name'?: string, 'actorId'?: string, 'policy'?: array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'agentUrn'?: string, 'agentName'?: string, 'createdAt'?: string|null, 'updatedAt'?: string|null, 'owning_user_id'?: string, 'mcpUrl'?: string}, 'mcpUrl'?: string, 'tools'?: list<string>}>
     */
    public function create(
        SessionCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'session'?: array{'endpoint_id'?: string, 'endpoint_version_id'?: string, 'version_number'?: int, 'sessionUrn'?: string, 'name'?: string, 'actorId'?: string, 'policy'?: array<string, mixed>|null, 'tools'?: array<string, mixed>, 'config'?: array<string, mixed>, 'network'?: array<string, mixed>, 'insights'?: array<string, mixed>, 'agentUrn'?: string, 'agentName'?: string, 'createdAt'?: string|null, 'updatedAt'?: string|null, 'owning_user_id'?: string, 'mcpUrl'?: string}, 'mcpUrl'?: string, 'tools'?: list<string>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/sessions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sessions_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/sessions/search
     *
     * @return Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSearch(
        ?string $query = null,
        ?string $endUserId = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sessions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/sessions/search',
            ['query' => $query, 'end_user_id' => $endUserId, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sessions_list_search',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/sessions/{session_urn}
     *
     * @return Response<array<string, mixed>>
     */
    public function delete(
        string $sessionUrn,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/sessions/'.Transport::segment($sessionUrn),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sessions_delete',
            ['session_urn' => $sessionUrn],
        );

        return $response;
    }
}
