<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VolumeSnapshots\CreateRequest;

final readonly class VolumeSnapshots
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /v2/volumes/snapshots/{snapshot_id}
     *
     * @return Response<null>
     */
    public function deleteById(
        string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/volumes/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumeSnapshots_delete_byId',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/volumes/snapshots/{snapshot_id}
     *
     * @return Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}>
     */
    public function getById(
        string $snapshotId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes/snapshots/'.Transport::segment($snapshotId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumeSnapshots_get_byId',
            ['snapshot_id' => $snapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/volumes/{volume_id}/snapshots
     *
     * @return Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $volumeId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId).'/snapshots',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'volumeSnapshots_list',
            ['volume_id' => $volumeId],
        );

        return $response;
    }

    /**
     * POST /v2/volumes/{volume_id}/snapshots
     *
     * @return Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}>
     */
    public function create(
        string $volumeId,
        CreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'id': string, 'name': string, 'created_at': string, 'regions': list<string>, 'min_disk_size': int, 'size_gigabytes': float, 'resource_id': string, 'resource_type': string, 'tags': list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/volumes/'.Transport::segment($volumeId).'/snapshots',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'volumeSnapshots_create',
            ['volume_id' => $volumeId],
        );

        return $response;
    }
}
