<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VpcSubnets\VpcSubnetCreate;
use WTroiano\DigitalOcean\Requests\VpcSubnets\VpcSubnetUpdate;

final readonly class VpcSubnets
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vpcs/{vpc_uuid}/subnets
     *
     * @return Response<array{'vpc_subnets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $vpcUuid,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_subnets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnets_list',
            ['vpc_uuid' => $vpcUuid],
        );

        return $response;
    }

    /**
     * POST /v2/vpcs/{vpc_uuid}/subnets
     *
     * @return Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}>
     */
    public function create(
        string $vpcUuid,
        VpcSubnetCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcSubnets_create',
            ['vpc_uuid' => $vpcUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}
     *
     * @return Response<null>
     */
    public function delete(
        string $vpcUuid,
        string $subnetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnets_delete',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}
     *
     * @return Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}>
     */
    public function get(
        string $vpcUuid,
        string $subnetUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnets_get',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}
     *
     * @return Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}>
     */
    public function update(
        string $vpcUuid,
        string $subnetUuid,
        VpcSubnetUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_subnet'?: array{'id': string, 'urn': string, 'name': string, 'ip_range': string, 'default'?: bool, 'type': string, 'region': string, 'created_at': string, 'meta'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcSubnets_update',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }

    /**
     * GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/members
     *
     * @param  'droplet'|'loadbalancer'|'kubernetes'|'dbaas'|'nat_gateway'|'app'|'nfs_share'|null  $resourceType
     * @return Response<array{'members'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listMembers(
        string $vpcUuid,
        string $subnetUuid,
        ?string $resourceType = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'members'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid).'/members',
            ['resource_type' => $resourceType, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnets_list_members',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }
}
