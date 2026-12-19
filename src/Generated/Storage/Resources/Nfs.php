<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Nfs\AccessPointRequest;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionAttach;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionDetach;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionReassign;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionResize;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionSnapshot;
use WTroiano\DigitalOcean\Requests\Nfs\NfsActionSwitchPerformanceTier;
use WTroiano\DigitalOcean\Requests\Nfs\NfsRequest;

final readonly class Nfs
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/nfs
     *
     * @return Response<array{'shares'?: list<array<string, mixed>>}>
     */
    public function list(
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'shares'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs',
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/nfs
     *
     * @return Response<array{'share'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'vpc_ids'?: list<string>, 'performance_tier'?: string, 'mount_path'?: string, 'host'?: string, 'access_points'?: list<array<string, mixed>>}}>
     */
    public function create(
        NfsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'share'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'vpc_ids'?: list<string>, 'performance_tier'?: string, 'mount_path'?: string, 'host'?: string, 'access_points'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/nfs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'nfs_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/nfs/access_points/{access_point_id}
     *
     * @return Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}, 'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}>
     */
    public function deleteAccessPoint(
        string $accessPointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}, 'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/nfs/access_points/'.Transport::segment($accessPointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_delete_access_point',
            ['access_point_id' => $accessPointId],
        );

        return $response;
    }

    /**
     * GET /v2/nfs/access_points/{access_point_id}
     *
     * @return Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}}>
     */
    public function getAccessPoint(
        string $accessPointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs/access_points/'.Transport::segment($accessPointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_get_access_point',
            ['access_point_id' => $accessPointId],
        );

        return $response;
    }

    /**
     * GET /v2/nfs/shares/{share_id}/access_points
     *
     * @param  'ACCESS_POINT_CREATING'|'ACCESS_POINT_ACTIVE'|'ACCESS_POINT_FAILED'|'ACCESS_POINT_DELETED'|null  $status
     * @return Response<array{'access_points': list<array<string, mixed>>}>
     */
    public function listAccessPoints(
        string $shareId,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_points': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs/shares/'.Transport::segment($shareId).'/access_points',
            ['status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_list_access_points',
            ['share_id' => $shareId],
        );

        return $response;
    }

    /**
     * POST /v2/nfs/shares/{share_id}/access_points
     *
     * @return Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}, 'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}>
     */
    public function createAccessPoint(
        string $shareId,
        AccessPointRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'access_point': array{'id': string, 'name': string, 'share_id': string, 'path': string, 'status': string, 'access_policy': array<string, mixed>, 'created_at': string, 'updated_at': string, 'is_default': bool, 'vpc_id'?: string}, 'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/nfs/shares/'.Transport::segment($shareId).'/access_points',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'nfs_create_access_point',
            ['share_id' => $shareId],
        );

        return $response;
    }

    /**
     * GET /v2/nfs/snapshots
     *
     * @return Response<array{'snapshots'?: list<array<string, mixed>>}>
     */
    public function listSnapshot(
        ?string $region = null,
        ?string $shareId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshots'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs/snapshots',
            ['region' => $region, 'share_id' => $shareId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_list_snapshot',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/nfs/snapshots/{nfs_snapshot_id}
     *
     * @return Response<null>
     */
    public function deleteSnapshot(
        string $nfsSnapshotId,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/nfs/snapshots/'.Transport::segment($nfsSnapshotId),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_delete_snapshot',
            ['nfs_snapshot_id' => $nfsSnapshotId],
        );

        return $response;
    }

    /**
     * GET /v2/nfs/snapshots/{nfs_snapshot_id}
     *
     * @return Response<array{'snapshot'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'share_id': string}}>
     */
    public function getSnapshot(
        string $nfsSnapshotId,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'share_id': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs/snapshots/'.Transport::segment($nfsSnapshotId),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_get_snapshot',
            ['nfs_snapshot_id' => $nfsSnapshotId],
        );

        return $response;
    }

    /**
     * DELETE /v2/nfs/{nfs_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $nfsId,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/nfs/'.Transport::segment($nfsId),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_delete',
            ['nfs_id' => $nfsId],
        );

        return $response;
    }

    /**
     * GET /v2/nfs/{nfs_id}
     *
     * @return Response<array{'share'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'vpc_ids'?: list<string>, 'performance_tier'?: string, 'mount_path'?: string, 'host'?: string, 'access_points'?: list<array<string, mixed>>}}>
     */
    public function get(
        string $nfsId,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'share'?: array{'id': string, 'name': string, 'size_gib': int, 'region': string, 'status': string, 'created_at': string, 'vpc_ids'?: list<string>, 'performance_tier'?: string, 'mount_path'?: string, 'host'?: string, 'access_points'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/nfs/'.Transport::segment($nfsId),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'nfs_get',
            ['nfs_id' => $nfsId],
        );

        return $response;
    }

    /**
     * POST /v2/nfs/{nfs_id}/actions
     *
     * @return Response<array{'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}>
     */
    public function createAction(
        string $nfsId,
        NfsActionResize|NfsActionSnapshot|NfsActionAttach|NfsActionDetach|NfsActionReassign|NfsActionSwitchPerformanceTier $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action': array{'id'?: string, 'region_slug': string, 'resource_id': string, 'resource_type': string, 'started_at': string, 'status': string, 'type': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/nfs/'.Transport::segment($nfsId).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'nfs_create_action',
            ['nfs_id' => $nfsId],
        );

        return $response;
    }
}
