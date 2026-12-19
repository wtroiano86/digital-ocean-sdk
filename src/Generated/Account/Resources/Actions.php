<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Actions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/actions',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'actions_list',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/actions/{action_id}
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function get(
        int $actionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/actions/'.Transport::segment($actionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'actions_get',
            ['action_id' => $actionId],
        );

        return $response;
    }
}
