<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Vpcnatgateways\VpcNatGatewayCreate;
use WTroiano\DigitalOcean\Requests\Vpcnatgateways\VpcNatGatewayUpdate;

final readonly class Vpcnatgateways
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vpc_nat_gateways
     *
     * @param  'new'|'provisioning'|'active'|'deleting'|'error'|'invalid'|null  $state
     * @param  'nyc1'|'nyc2'|'nyc3'|'ams2'|'ams3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'lon1'|'fra1'|'tor1'|'blr1'|'syd1'|'atl1'|null  $region
     * @param  'public'|null  $type
     * @return Response<array{'vpc_nat_gateways'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $state = null,
        ?string $region = null,
        ?string $type = null,
        ?string $name = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_nat_gateways'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpc_nat_gateways',
            ['per_page' => $perPage, 'page' => $page, 'state' => $state, 'region' => $region, 'type' => $type, 'name' => $name],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcnatgateways_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/vpc_nat_gateways
     *
     * @return Response<array{'vpc_nat_gateway'?: array{'name': string, 'type': string, 'region': string, 'size': int, 'vpcs': list<array<string, mixed>>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int, 'egresses'?: array<string, mixed>}}>
     */
    public function create(
        VpcNatGatewayCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_nat_gateway'?: array{'name': string, 'type': string, 'region': string, 'size': int, 'vpcs': list<array<string, mixed>>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int, 'egresses'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vpc_nat_gateways',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcnatgateways_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/vpc_nat_gateways/{id}
     *
     * @return Response<null>
     */
    public function delete(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vpc_nat_gateways/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcnatgateways_delete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/vpc_nat_gateways/{id}
     *
     * @return Response<array{'vpc_nat_gateway'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'state'?: string, 'region'?: string, 'size'?: int, 'vpcs'?: list<array<string, mixed>>, 'egresses'?: array<string, mixed>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function get(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_nat_gateway'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'state'?: string, 'region'?: string, 'size'?: int, 'vpcs'?: list<array<string, mixed>>, 'egresses'?: array<string, mixed>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vpc_nat_gateways/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vpcnatgateways_get',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/vpc_nat_gateways/{id}
     *
     * @return Response<array{'vpc_nat_gateway'?: array{'name': string, 'size': int, 'vpcs'?: list<array<string, mixed>>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int}}>
     */
    public function update(
        string $id,
        VpcNatGatewayUpdate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vpc_nat_gateway'?: array{'name': string, 'size': int, 'vpcs'?: list<array<string, mixed>>, 'udp_timeout_seconds'?: int, 'icmp_timeout_seconds'?: int, 'tcp_timeout_seconds'?: int}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/vpc_nat_gateways/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vpcnatgateways_update',
            ['id' => $id],
        );

        return $response;
    }
}
