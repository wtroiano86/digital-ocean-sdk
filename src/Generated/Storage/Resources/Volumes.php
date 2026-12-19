<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Volumes\VolumesExt4;
use WTroiano\DigitalOcean\Requests\Volumes\VolumesXfs;

final readonly class Volumes
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /v2/volumes
     *
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'|null  $region
     * @return Response<null>
     */
    public function deleteByName(
        ?string $name = null,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/volumes',
            ['name' => $name, 'region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumes_delete_byName',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/volumes
     *
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'|null  $region
     * @return Response<array{'volumes': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?string $name = null,
        ?string $region = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'volumes': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes',
            ['name' => $name, 'region' => $region, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumes_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/volumes
     *
     * @return Response<array{'volume'?: array{'id'?: string, 'droplet_ids'?: list<mixed>|null, 'name'?: string, 'description'?: string, 'size_gigabytes'?: int, 'created_at'?: string, 'tags'?: list<mixed>|null, 'region'?: array<string, mixed>, 'filesystem_type'?: string, 'filesystem_label'?: string}}>
     */
    public function create(
        VolumesExt4|VolumesXfs $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'volume'?: array{'id'?: string, 'droplet_ids'?: list<mixed>|null, 'name'?: string, 'description'?: string, 'size_gigabytes'?: int, 'created_at'?: string, 'tags'?: list<mixed>|null, 'region'?: array<string, mixed>, 'filesystem_type'?: string, 'filesystem_label'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/volumes',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'volumes_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/volumes/{volume_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $volumeId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumes_delete',
            ['volume_id' => $volumeId],
        );

        return $response;
    }

    /**
     * GET /v2/volumes/{volume_id}
     *
     * @return Response<array{'volume'?: array{'id'?: string, 'droplet_ids'?: list<mixed>|null, 'name'?: string, 'description'?: string, 'size_gigabytes'?: int, 'created_at'?: string, 'tags'?: list<mixed>|null, 'region'?: array<string, mixed>, 'filesystem_type'?: string, 'filesystem_label'?: string}}>
     */
    public function get(
        string $volumeId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'volume'?: array{'id'?: string, 'droplet_ids'?: list<mixed>|null, 'name'?: string, 'description'?: string, 'size_gigabytes'?: int, 'created_at'?: string, 'tags'?: list<mixed>|null, 'region'?: array<string, mixed>, 'filesystem_type'?: string, 'filesystem_label'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumes_get',
            ['volume_id' => $volumeId],
        );

        return $response;
    }
}
