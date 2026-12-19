<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VpcPeerings\CreateRequest;
use WTroiano\DigitalOcean\Requests\VpcPeerings\PatchRequest;

final readonly class VpcPeerings
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vpc_peerings
     *
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'|null  $region
     * @return Response<array{'vpc_peerings'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_peerings'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpc_peerings',
            ['per_page' => $perPage, 'page' => $page, 'region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcPeerings_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/vpc_peerings
     *
     * @return Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function create(
        CreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpc_peerings',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcPeerings_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/vpc_peerings/{vpc_peering_id}
     *
     * @return Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function delete(
        string $vpcPeeringId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vpc_peerings/'.Transport::segment($vpcPeeringId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcPeerings_delete',
            ['vpc_peering_id' => $vpcPeeringId],
        );

        return $response;
    }

    /**
     * GET /v2/vpc_peerings/{vpc_peering_id}
     *
     * @return Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function get(
        string $vpcPeeringId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpc_peerings/'.Transport::segment($vpcPeeringId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcPeerings_get',
            ['vpc_peering_id' => $vpcPeeringId],
        );

        return $response;
    }

    /**
     * PATCH /v2/vpc_peerings/{vpc_peering_id}
     *
     * @return Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}>
     */
    public function patch(
        string $vpcPeeringId,
        PatchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_peering'?: array{'id'?: string, 'created_at'?: string, 'status'?: string, 'vpc_ids'?: list<string>, 'name'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/vpc_peerings/'.Transport::segment($vpcPeeringId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcPeerings_patch',
            ['vpc_peering_id' => $vpcPeeringId],
        );

        return $response;
    }
}
