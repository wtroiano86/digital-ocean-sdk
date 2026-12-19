<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Autoscalepools\AutoscalePoolCreate;

final readonly class Autoscalepools
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/droplets/autoscale
     *
     * @return Response<array{'autoscale_pools'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $name = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'autoscale_pools'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale',
            ['per_page' => $perPage, 'page' => $page, 'name' => $name],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/droplets/autoscale
     *
     * @return Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}>
     */
    public function create(
        AutoscalePoolCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'autoscalepools_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/droplets/autoscale/{autoscale_pool_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $autoscalePoolId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_delete',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/autoscale/{autoscale_pool_id}
     *
     * @return Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}>
     */
    public function get(
        string $autoscalePoolId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_get',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }

    /**
     * PUT /v2/droplets/autoscale/{autoscale_pool_id}
     *
     * @return Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}>
     */
    public function update(
        string $autoscalePoolId,
        AutoscalePoolCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'autoscale_pool'?: array{'id': string, 'name': string, 'config': array<string, mixed>, 'droplet_template': array<string, mixed>, 'current_utilization'?: array<string, mixed>, 'created_at': string, 'updated_at': string, 'status': string, 'active_resources_count': int}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'autoscalepools_update',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }

    /**
     * DELETE /v2/droplets/autoscale/{autoscale_pool_id}/dangerous
     *
     * @return Response<null>
     */
    public function deleteDangerous(
        string $autoscalePoolId,
        bool $xDangerous,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId).'/dangerous',
            [],
            ['X-Dangerous' => $xDangerous],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_delete_dangerous',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/autoscale/{autoscale_pool_id}/history
     *
     * @return Response<array{'history'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listHistory(
        string $autoscalePoolId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'history'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId).'/history',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_list_history',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/autoscale/{autoscale_pool_id}/members
     *
     * @return Response<array{'droplets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listMembers(
        string $autoscalePoolId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/autoscale/'.Transport::segment($autoscalePoolId).'/members',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'autoscalepools_list_members',
            ['autoscale_pool_id' => $autoscalePoolId],
        );

        return $response;
    }
}
