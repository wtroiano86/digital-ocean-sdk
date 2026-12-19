<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Vpcs\CreatePeeringsRequest;
use WTroiano\DigitalOcean\Requests\Vpcs\CreateRequest;
use WTroiano\DigitalOcean\Requests\Vpcs\PatchPeeringsRequest;
use WTroiano\DigitalOcean\Requests\Vpcs\PatchRequest;
use WTroiano\DigitalOcean\Requests\Vpcs\UpdateRequest;

final readonly class Vpcs
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vpcs
     *
     * @return Response<array{'vpcs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpcs'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcs_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/vpcs
     *
     * @return Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}>
     */
    public function create(
        CreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpcs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcs_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/vpcs/{vpc_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $vpcId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcs_delete',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * GET /v2/vpcs/{vpc_id}
     *
     * @return Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}>
     */
    public function get(
        string $vpcId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcs_get',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * PATCH /v2/vpcs/{vpc_id}
     *
     * @return Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}>
     */
    public function patch(
        string $vpcId,
        PatchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcs_patch',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * PUT /v2/vpcs/{vpc_id}
     *
     * @return Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}>
     */
    public function update(
        string $vpcId,
        UpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc'?: array{'name'?: string, 'description'?: string, 'region'?: string, 'ip_range'?: string, 'default'?: bool, 'id'?: string, 'urn'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcs_update',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * GET /v2/vpcs/{vpc_id}/members
     *
     * @param  'droplet'|'loadbalancer'|'kubernetes'|'dbaas'|'nat_gateway'|'app'|'nfs_share'|null  $resourceType
     * @return Response<array{'members'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listMembers(
        string $vpcId,
        ?string $resourceType = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'members'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId).'/members',
            ['resource_type' => $resourceType, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcs_list_members',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * GET /v2/vpcs/{vpc_id}/peerings
     *
     * @return Response<array{'peerings'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listPeerings(
        string $vpcId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'peerings'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId).'/peerings',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcs_list_peerings',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * POST /v2/vpcs/{vpc_id}/peerings
     *
     * @return Response<array{'peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function createPeerings(
        string $vpcId,
        CreatePeeringsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId).'/peerings',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcs_create_peerings',
            ['vpc_id' => $vpcId],
        );

        return $response;
    }

    /**
     * PATCH /v2/vpcs/{vpc_id}/peerings/{vpc_peering_id}
     *
     * @return Response<array{'peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function patchPeerings(
        string $vpcId,
        string $vpcPeeringId,
        PatchPeeringsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcId).'/peerings/'.Transport::segment($vpcPeeringId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcs_patch_peerings',
            ['vpc_id' => $vpcId, 'vpc_peering_id' => $vpcPeeringId],
        );

        return $response;
    }
}
