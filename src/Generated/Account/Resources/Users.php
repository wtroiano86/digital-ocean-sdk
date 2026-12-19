<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Users
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/users
     *
     * @param  'created_at'|'user_id'|'session_count'|'connection_count'|null  $sort
     * @param  'asc'|'desc'|null  $sortDirection
     * @return Response<array{'user_ids'?: list<string>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function list(
        ?string $userId = null,
        ?string $sort = null,
        ?string $sortDirection = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user_ids'?: list<string>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/users',
            ['user_id' => $userId, 'sort' => $sort, 'sort_direction' => $sortDirection, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'users_list',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/users/{user_id}
     *
     * @return Response<array{'user'?: array{'user_id'?: string, 'sessions'?: list<array<string, mixed>>, 'connections'?: list<array<string, mixed>>}}>
     */
    public function get(
        string $userId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user'?: array{'user_id'?: string, 'sessions'?: list<array<string, mixed>>, 'connections'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/users/'.Transport::segment($userId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'users_get',
            ['user_id' => $userId],
        );

        return $response;
    }
}
