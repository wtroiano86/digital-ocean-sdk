<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\FloatingIPs\FloatingIpCreate0;
use WTroiano\DigitalOcean\Requests\FloatingIPs\FloatingIpCreate1;

final readonly class FloatingIPs
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/floating_ips
     *
     * @param  'created_at'|'updated_at'|'ip'|'id'|'droplet_id'|null  $sort
     * @param  'asc'|'desc'|null  $sortDirection
     * @return Response<array{'floating_ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $sort = null,
        ?string $sortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'floating_ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/floating_ips',
            ['per_page' => $perPage, 'page' => $page, 'sort' => $sort, 'sort_direction' => $sortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'floatingIPs_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/floating_ips
     *
     * @return Response<array{'floating_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}, 'links'?: array{'droplets'?: list<array<string, mixed>>, 'actions'?: list<array<string, mixed>>}}>
     */
    public function create(
        FloatingIpCreate0|FloatingIpCreate1 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'floating_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}, 'links'?: array{'droplets'?: list<array<string, mixed>>, 'actions'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/floating_ips',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'floatingIPs_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/floating_ips/{floating_ip}
     *
     * @return Response<null>
     */
    public function delete(
        string $floatingIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/floating_ips/'.Transport::segment($floatingIp),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'floatingIPs_delete',
            ['floating_ip' => $floatingIp],
        );

        return $response;
    }

    /**
     * GET /v2/floating_ips/{floating_ip}
     *
     * @return Response<array{'floating_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}}>
     */
    public function get(
        string $floatingIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'floating_ip'?: array{'ip'?: string, 'region'?: array<string, mixed>, 'droplet'?: mixed|array<string, mixed>, 'locked'?: bool, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/floating_ips/'.Transport::segment($floatingIp),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'floatingIPs_get',
            ['floating_ip' => $floatingIp],
        );

        return $response;
    }
}
