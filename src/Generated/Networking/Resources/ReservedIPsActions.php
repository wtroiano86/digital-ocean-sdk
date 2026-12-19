<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ReservedIPsActions\ReservedIpActionAssign;
use WTroiano\DigitalOcean\Requests\ReservedIPsActions\ReservedIpActionUnassign;

final readonly class ReservedIPsActions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/reserved_ips/{reserved_ip}/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $reservedIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ips/'.Transport::segment($reservedIp).'/actions',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPsActions_list',
            ['reserved_ip' => $reservedIp],
        );

        return $response;
    }

    /**
     * POST /v2/reserved_ips/{reserved_ip}/actions
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}>
     */
    public function post(
        string $reservedIp,
        ReservedIpActionUnassign|ReservedIpActionAssign|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/reserved_ips/'.Transport::segment($reservedIp).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'reservedIPsActions_post',
            ['reserved_ip' => $reservedIp],
        );

        return $response;
    }

    /**
     * GET /v2/reserved_ips/{reserved_ip}/actions/{action_id}
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}>
     */
    public function get(
        string $reservedIp,
        int $actionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reserved_ips/'.Transport::segment($reservedIp).'/actions/'.Transport::segment($actionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'reservedIPsActions_get',
            ['reserved_ip' => $reservedIp, 'action_id' => $actionId],
        );

        return $response;
    }
}
