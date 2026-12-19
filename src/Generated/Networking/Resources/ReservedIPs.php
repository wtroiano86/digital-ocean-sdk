<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ReservedIPs\ReservedIpCreate0;
use WTroiano\DigitalOcean\Requests\ReservedIPs\ReservedIpCreate1;

final readonly class ReservedIPs
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/reserved_ips
     *
     * @param  'created_at'|'updated_at'|'ip'|'id'|'droplet_id'|null  $sort
     * @param  'asc'|'desc'|null  $sortDirection
     * @return Response<array{'reserved_ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $sort = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ips',
            ['per_page' => $perPage, 'page' => $page, 'sort' => $sort, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPs_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/reserved_ips
     *
     * @return Response<array{'reserved_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}, 'links'?: array{'droplets'?: list<array<string, mixed>>, 'actions'?: list<array<string, mixed>>}}>
     */
    public function create(
        ReservedIpCreate0|ReservedIpCreate1 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}, 'links'?: array{'droplets'?: list<array<string, mixed>>, 'actions'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/reserved_ips',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'reservedIPs_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/reserved_ips/{reserved_ip}
     *
     * @return Response<null>
     */
    public function delete(
        string $reservedIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/reserved_ips/'.Transport::segment($reservedIp),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPs_delete',
            ['reserved_ip' => $reservedIp],
        );

        return $response;
    }

    /**
     * GET /v2/reserved_ips/{reserved_ip}
     *
     * @return Response<array{'reserved_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}}>
     */
    public function get(
        string $reservedIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ips/'.Transport::segment($reservedIp),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPs_get',
            ['reserved_ip' => $reservedIp],
        );

        return $response;
    }
}
