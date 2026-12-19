<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ProviderCredentials\ProviderCredentialCreate;
use WTroiano\DigitalOcean\Requests\ProviderCredentials\ProviderCredentialUpdate;

final readonly class ProviderCredentials
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/provider-credentials
     *
     * @return Response<array{'credentials'?: list<array<string, mixed>>}>
     */
    public function list(
        ?string $provider = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credentials'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/provider-credentials',
            ['provider' => $provider],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'providerCredentials_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/provider-credentials
     *
     * @return Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}>
     */
    public function create(
        ProviderCredentialCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/provider-credentials',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'providerCredentials_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/provider-credentials/{id}
     *
     * @return Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}>
     */
    public function delete(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/provider-credentials/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'providerCredentials_delete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/provider-credentials/{id}
     *
     * @return Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}>
     */
    public function get(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/provider-credentials/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'providerCredentials_get',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PATCH /v2/action-gateway/provider-credentials/{id}
     *
     * @return Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}>
     */
    public function update(
        string $id,
        ProviderCredentialUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credential'?: array{'id'?: string, 'provider'?: string, 'display_name'?: string, 'kind'?: string, 'base_url'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'owning_user_id'?: string, 'reusable_by_team'?: bool, 'redirect_url'?: string, 'scope'?: string, 'discovery'?: array<string, mixed>|null}, 'revoked_connections'?: int, 'scopes'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/action-gateway/provider-credentials/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'providerCredentials_update',
            ['id' => $id],
        );

        return $response;
    }
}
