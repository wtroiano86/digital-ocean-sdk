<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\SpacesKey\Key;

final readonly class SpacesKey
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/spaces/keys
     *
     * @return Response<array{'keys'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $sort = null,
        ?string $sortDirection = null,
        ?string $name = null,
        ?string $bucket = null,
        ?string $permission = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'keys'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/spaces/keys',
            ['per_page' => $perPage, 'page' => $page, 'sort' => $sort, 'sort_direction' => $sortDirection, 'name' => $name, 'bucket' => $bucket, 'permission' => $permission],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spacesKey_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/spaces/keys
     *
     * @return Response<array{'key'?: array{'secret_key'?: string, 'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}>
     */
    public function create(
        Key $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'key'?: array{'secret_key'?: string, 'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/spaces/keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'spacesKey_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/spaces/keys/{access_key}
     *
     * @return Response<null>
     */
    public function delete(
        string $accessKey,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/spaces/keys/'.Transport::segment($accessKey),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spacesKey_delete',
            ['access_key' => $accessKey],
        );

        return $response;
    }

    /**
     * GET /v2/spaces/keys/{access_key}
     *
     * @return Response<array{'keys'?: list<array<string, mixed>>}>
     */
    public function get(
        string $accessKey,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'keys'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/spaces/keys/'.Transport::segment($accessKey),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spacesKey_get',
            ['access_key' => $accessKey],
        );

        return $response;
    }

    /**
     * PATCH /v2/spaces/keys/{access_key}
     *
     * @return Response<array{'key'?: array{'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}>
     */
    public function patch(
        string $accessKey,
        Key $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'key'?: array{'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/spaces/keys/'.Transport::segment($accessKey),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'spacesKey_patch',
            ['access_key' => $accessKey],
        );

        return $response;
    }

    /**
     * PUT /v2/spaces/keys/{access_key}
     *
     * @return Response<array{'key'?: array{'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}>
     */
    public function update(
        string $accessKey,
        Key $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'key'?: array{'name'?: string, 'grants'?: list<array<string, mixed>>, 'access_key'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/spaces/keys/'.Transport::segment($accessKey),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'spacesKey_update',
            ['access_key' => $accessKey],
        );

        return $response;
    }
}
