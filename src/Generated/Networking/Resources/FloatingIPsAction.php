<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\FloatingIPsAction\FloatingIpActionAssign;
use WTroiano\DigitalOcean\Requests\FloatingIPsAction\FloatingIpActionUnassign;

final readonly class FloatingIPsAction
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/floating_ips/{floating_ip}/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $floatingIp,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/floating_ips/'.Transport::segment($floatingIp).'/actions',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'floatingIPsAction_list',
            ['floating_ip' => $floatingIp],
        );

        return $response;
    }

    /**
     * POST /v2/floating_ips/{floating_ip}/actions
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}>
     */
    public function post(
        string $floatingIp,
        FloatingIpActionUnassign|FloatingIpActionAssign|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/floating_ips/'.Transport::segment($floatingIp).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'floatingIPsAction_post',
            ['floating_ip' => $floatingIp],
        );

        return $response;
    }

    /**
     * GET /v2/floating_ips/{floating_ip}/actions/{action_id}
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}>
     */
    public function get(
        string $floatingIp,
        int $actionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/floating_ips/'.Transport::segment($floatingIp).'/actions/'.Transport::segment($actionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'floatingIPsAction_get',
            ['floating_ip' => $floatingIp, 'action_id' => $actionId],
        );

        return $response;
    }
}
