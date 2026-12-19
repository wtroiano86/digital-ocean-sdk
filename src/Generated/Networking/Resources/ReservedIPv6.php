<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ReservedIPv6\ReservedIpv6Create;

final readonly class ReservedIPv6
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/reserved_ipv6
     *
     * @return Response<array{'reserved_ipv6s'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ipv6s'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ipv6',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPv6_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/reserved_ipv6
     *
     * @return Response<array{'reserved_ipv6'?: array{'ip'?: string, 'region_slug'?: string, 'reserved_at'?: string}}>
     */
    public function create(
        ReservedIpv6Create $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ipv6'?: array{'ip'?: string, 'region_slug'?: string, 'reserved_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/reserved_ipv6',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'reservedIPv6_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/reserved_ipv6/{reserved_ipv6}
     *
     * @return Response<null>
     */
    public function delete(
        string $reservedIpv6,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/reserved_ipv6/'.Transport::segment($reservedIpv6),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPv6_delete',
            ['reserved_ipv6' => $reservedIpv6],
        );

        return $response;
    }

    /**
     * GET /v2/reserved_ipv6/{reserved_ipv6}
     *
     * @return Response<array{'reserved_ipv6'?: array{'ip'?: string, 'reserved_at'?: string, 'region_slug'?: string, 'droplet'?: mixed|array<string, mixed>}}>
     */
    public function get(
        string $reservedIpv6,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ipv6'?: array{'ip'?: string, 'reserved_at'?: string, 'region_slug'?: string, 'droplet'?: mixed|array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ipv6/'.Transport::segment($reservedIpv6),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPv6_get',
            ['reserved_ipv6' => $reservedIpv6],
        );

        return $response;
    }
}
