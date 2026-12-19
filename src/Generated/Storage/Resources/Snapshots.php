<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Snapshots
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/snapshots
     *
     * @param  'droplet'|'volume'|null  $resourceType
     * @return Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $resourceType = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/snapshots',
            ['per_page' => $perPage, 'page' => $page, 'resource_type' => $resourceType],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'snapshots_list',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/snapshots/{snapshot_id}
     *
     * @return Response<null>
     */
    public function delete(
        int|string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'snapshots_delete',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/snapshots/{snapshot_id}
     *
     * @return Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}>
     */
    public function get(
        int|string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'snapshots_get',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * DELETE /v2/snapshots/{snapshot_id}/regions/{region}
     *
     * @return Response<null>
     */
    public function deleteRegion(
        int|string $snapshotId,
        string $region,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/snapshots/'.Transport::segment($snapshotId).'/regions/'.Transport::segment($region),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'snapshots_delete_region',
            ['snapshot_id' => $snapshotId, 'region' => $region],
        );

        return $response;
    }
}
