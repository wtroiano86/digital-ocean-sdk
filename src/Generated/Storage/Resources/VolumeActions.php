<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VolumeActions\VolumeActionPostAttach;
use WTroiano\DigitalOcean\Requests\VolumeActions\VolumeActionPostDetach;
use WTroiano\DigitalOcean\Requests\VolumeActions\VolumeActionPostResize;

final readonly class VolumeActions
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/volumes/actions
     *
     * @return Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function post(
        VolumeActionPostAttach|VolumeActionPostDetach $body,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/volumes/actions',
            ['per_page' => $perPage, 'page' => $page],
            [],
            $body,
            $options,
            'application/json',
            true,
            'volumeActions_post',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/volumes/{volume_id}/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $volumeId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId).'/actions',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumeActions_list',
            ['volume_id' => $volumeId],
        );

        return $response;
    }

    /**
     * POST /v2/volumes/{volume_id}/actions
     *
     * @return Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function postById(
        string $volumeId,
        VolumeActionPostAttach|VolumeActionPostDetach|VolumeActionPostResize $body,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId).'/actions',
            ['per_page' => $perPage, 'page' => $page],
            [],
            $body,
            $options,
            'application/json',
            true,
            'volumeActions_post_byId',
            ['volume_id' => $volumeId],
        );

        return $response;
    }

    /**
     * GET /v2/volumes/{volume_id}/actions/{action_id}
     *
     * @return Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function get(
        string $volumeId,
        int $actionId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'type'?: string, 'resource_id'?: int|null, 'id'?: int, 'status'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId).'/actions/'.Transport::segment($actionId),
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumeActions_get',
            ['volume_id' => $volumeId, 'action_id' => $actionId],
        );

        return $response;
    }
}
