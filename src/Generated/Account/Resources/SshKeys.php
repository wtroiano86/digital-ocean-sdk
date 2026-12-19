<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\SshKeys\UpdateRequest;

final readonly class SshKeys
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/account/keys
     *
     * @return Response<array{'ssh_keys'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ssh_keys'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/account/keys',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sshKeys_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/account/keys
     *
     * @return Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}>
     */
    public function create(
        \WTroiano\DigitalOcean\Requests\SshKeys\SshKeys $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/account/keys',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sshKeys_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/account/keys/{ssh_key_identifier}
     *
     * @return Response<null>
     */
    public function delete(
        int|string $sshKeyIdentifier,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/account/keys/'.Transport::segment($sshKeyIdentifier),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sshKeys_delete',
            ['ssh_key_identifier' => $sshKeyIdentifier],
        );

        return $response;
    }

    /**
     * GET /v2/account/keys/{ssh_key_identifier}
     *
     * @return Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}>
     */
    public function get(
        int|string $sshKeyIdentifier,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/account/keys/'.Transport::segment($sshKeyIdentifier),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sshKeys_get',
            ['ssh_key_identifier' => $sshKeyIdentifier],
        );

        return $response;
    }

    /**
     * PUT /v2/account/keys/{ssh_key_identifier}
     *
     * @return Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}>
     */
    public function update(
        int|string $sshKeyIdentifier,
        UpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ssh_key'?: array{'id'?: int, 'fingerprint'?: string, 'public_key': string, 'name': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/account/keys/'.Transport::segment($sshKeyIdentifier),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'sshKeys_update',
            ['ssh_key_identifier' => $sshKeyIdentifier],
        );

        return $response;
    }
}
