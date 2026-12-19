<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VpcSubnetRoutes\RouteCreate;
use WTroiano\DigitalOcean\Requests\VpcSubnetRoutes\RouteUpdate;

final readonly class VpcSubnetRoutes
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes
     *
     * @return Response<array{'routes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $vpcUuid,
        string $subnetUuid,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'routes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid).'/routes',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnetRoutes_list',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }

    /**
     * POST /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes
     *
     * @return Response<array{'route'?: array{'id': string, 'type': string, 'destination_cidr': string, 'target_urns': list<string>, 'modifiable'?: bool, 'created_at'?: string}}>
     */
    public function create(
        string $vpcUuid,
        string $subnetUuid,
        RouteCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'route'?: array{'id': string, 'type': string, 'destination_cidr': string, 'target_urns': list<string>, 'modifiable'?: bool, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid).'/routes',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcSubnetRoutes_create',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes/{route_uuid}
     *
     * @return Response<null>
     */
    public function delete(
        string $vpcUuid,
        string $subnetUuid,
        string $routeUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid).'/routes/'.Transport::segment($routeUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcSubnetRoutes_delete',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid, 'route_uuid' => $routeUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes/{route_uuid}
     *
     * @return Response<array{'route'?: array{'id': string, 'type': string, 'destination_cidr': string, 'target_urns': list<string>, 'modifiable'?: bool, 'created_at'?: string}}>
     */
    public function update(
        string $vpcUuid,
        string $subnetUuid,
        string $routeUuid,
        RouteUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'route'?: array{'id': string, 'type': string, 'destination_cidr': string, 'target_urns': list<string>, 'modifiable'?: bool, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/vpcs/'.Transport::segment($vpcUuid).'/subnets/'.Transport::segment($subnetUuid).'/routes/'.Transport::segment($routeUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcSubnetRoutes_update',
            ['vpc_uuid' => $vpcUuid, 'subnet_uuid' => $subnetUuid, 'route_uuid' => $routeUuid],
        );

        return $response;
    }
}
