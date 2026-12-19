<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\MicrovmAccessTokens\MicrovmAccessTokenCreate;

final readonly class MicrovmAccessTokens
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/microvms/{microvm_id}/access_tokens
     *
     * @return Response<array{'access_tokens'?: list<array<string, mixed>>}>
     */
    public function list(
        string $microvmId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_tokens'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/access_tokens',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmAccessTokens_list',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * POST /v2/microvms/{microvm_id}/access_tokens
     *
     * @return Response<array{'access_token'?: array{'id': string, 'micro_vm_id': string, 'name': string, 'created_at': string, 'expires_at'?: string, 'token': string}}>
     */
    public function create(
        string $microvmId,
        MicrovmAccessTokenCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_token'?: array{'id': string, 'micro_vm_id': string, 'name': string, 'created_at': string, 'expires_at'?: string, 'token': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/access_tokens',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvmAccessTokens_create',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * DELETE /v2/microvms/{microvm_id}/access_tokens/{token_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $microvmId,
        string $tokenId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/access_tokens/'.Transport::segment($tokenId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmAccessTokens_delete',
            ['microvm_id' => $microvmId, 'token_id' => $tokenId],
        );

        return $response;
    }
}
