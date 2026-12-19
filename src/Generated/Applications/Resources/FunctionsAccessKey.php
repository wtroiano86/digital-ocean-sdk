<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\FunctionsAccessKey\AccessKeyCreateRequest;
use WTroiano\DigitalOcean\Requests\FunctionsAccessKey\UpdateRequest;

final readonly class FunctionsAccessKey
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/functions/namespaces/{namespace_id}/keys
     *
     * @return Response<array{'access_keys'?: list<array<string, mixed>>, 'count'?: int}>
     */
    public function list(
        string $namespaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_keys'?: list<array<string, mixed>>, 'count'?: int}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/keys',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functionsAccessKey_list',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * POST /v2/functions/namespaces/{namespace_id}/keys
     *
     * @return Response<array{'access_key'?: array{'secret'?: string, 'id'?: string, 'name'?: string, 'expires_at'?: string|null, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function create(
        string $namespaceId,
        AccessKeyCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_key'?: array{'secret'?: string, 'id'?: string, 'name'?: string, 'expires_at'?: string|null, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'functionsAccessKey_create',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * DELETE /v2/functions/namespaces/{namespace_id}/keys/{key_id}
     *
     * @return Response<array<string, mixed>>
     */
    public function delete(
        string $namespaceId,
        string $keyId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/keys/'.Transport::segment($keyId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functionsAccessKey_delete',
            ['namespace_id' => $namespaceId, 'key_id' => $keyId],
        );

        return $response;
    }

    /**
     * PUT /v2/functions/namespaces/{namespace_id}/keys/{key_id}
     *
     * @return Response<array{'access_key'?: array{'id'?: string, 'name'?: string, 'expires_at'?: string|null, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function update(
        string $namespaceId,
        string $keyId,
        UpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_key'?: array{'id'?: string, 'name'?: string, 'expires_at'?: string|null, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/keys/'.Transport::segment($keyId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'functionsAccessKey_update',
            ['namespace_id' => $namespaceId, 'key_id' => $keyId],
        );

        return $response;
    }
}
