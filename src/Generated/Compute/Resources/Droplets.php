<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Droplets\DropletMultiCreate;
use WTroiano\DigitalOcean\Requests\Droplets\DropletSingleCreate;
use WTroiano\DigitalOcean\Requests\Droplets\SelectiveDestroyAssociatedResource;

final readonly class Droplets
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /v2/droplets
     *
     * @return Response<null>
     */
    public function destroyByTag(
        string $tagName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets',
            ['tag_name' => $tagName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_destroy_byTag',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/droplets
     *
     * @param  'droplets'|'gpus'|null  $type
     * @return Response<array{'droplets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $tagName = null,
        ?string $name = null,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplets'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets',
            ['per_page' => $perPage, 'page' => $page, 'tag_name' => $tagName, 'name' => $name, 'type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/droplets
     *
     * @return Response<array{'droplet': array<string, mixed>, 'links': array<string, mixed>}|array{'droplets': list<array<string, mixed>>, 'links': array<string, mixed>}>
     */
    public function create(
        DropletSingleCreate|DropletMultiCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplet': array<string, mixed>, 'links': array<string, mixed>}|array{'droplets': list<array<string, mixed>>, 'links': array<string, mixed>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/droplets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'droplets_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/backups/policies
     *
     * @return Response<array{'policies'?: array<string, mixed>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listBackupPolicies(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policies'?: array<string, mixed>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/backups/policies',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_backup_policies',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/backups/supported_policies
     *
     * @return Response<array{'supported_policies'?: list<array<string, mixed>>}>
     */
    public function listSupportedBackupPolicies(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'supported_policies'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/backups/supported_policies',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_supported_backup_policies',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/droplets/{droplet_id}
     *
     * @return Response<null>
     */
    public function destroy(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_destroy',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}
     *
     * @return Response<array{'droplet'?: array{'id': int, 'name': string, 'memory': int, 'vcpus': int, 'disk': int, 'disk_info'?: list<array<string, mixed>>, 'locked': bool, 'status': string, 'kernel'?: array<string, mixed>|null, 'created_at': string, 'features': list<string>, 'backup_ids': list<int>, 'next_backup_window': array<string, mixed>|null, 'snapshot_ids': list<int>, 'image': array<string, mixed>, 'volume_ids': list<string>, 'size': array<string, mixed>, 'size_slug': string, 'networks': array<string, mixed>, 'region': array<string, mixed>, 'tags': list<string>, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'gpu_info'?: array<string, mixed>}}>
     */
    public function get(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplet'?: array{'id': int, 'name': string, 'memory': int, 'vcpus': int, 'disk': int, 'disk_info'?: list<array<string, mixed>>, 'locked': bool, 'status': string, 'kernel'?: array<string, mixed>|null, 'created_at': string, 'features': list<string>, 'backup_ids': list<int>, 'next_backup_window': array<string, mixed>|null, 'snapshot_ids': list<int>, 'image': array<string, mixed>, 'volume_ids': list<string>, 'size': array<string, mixed>, 'size_slug': string, 'networks': array<string, mixed>, 'region': array<string, mixed>, 'tags': list<string>, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'gpu_info'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_get',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/backups
     *
     * @return Response<array{'backups'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listBackups(
        int $dropletId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'backups'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/backups',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_backups',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/backups/policy
     *
     * @return Response<array{'policy'?: array{'droplet_id'?: int, 'backup_enabled'?: bool, 'backup_policy'?: array<string, mixed>, 'next_backup_window'?: array<string, mixed>|null}}>
     */
    public function getBackupPolicy(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy'?: array{'droplet_id'?: int, 'backup_enabled'?: bool, 'backup_policy'?: array<string, mixed>, 'next_backup_window'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/backups/policy',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_get_backup_policy',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/destroy_with_associated_resources
     *
     * @return Response<array{'reserved_ips'?: list<array<string, mixed>>, 'floating_ips'?: list<array<string, mixed>>, 'snapshots'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}>
     */
    public function listAssociatedResources(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'reserved_ips'?: list<array<string, mixed>>, 'floating_ips'?: list<array<string, mixed>>, 'snapshots'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/destroy_with_associated_resources',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_associatedResources',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * DELETE /v2/droplets/{droplet_id}/destroy_with_associated_resources/dangerous
     *
     * @return Response<null>
     */
    public function destroyWithAssociatedResourcesDangerous(
        int $dropletId,
        bool $xDangerous,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/destroy_with_associated_resources/dangerous',
            [],
            ['X-Dangerous' => $xDangerous],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_destroy_withAssociatedResourcesDangerous',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * POST /v2/droplets/{droplet_id}/destroy_with_associated_resources/retry
     *
     * @return Response<null>
     */
    public function destroyRetryWithAssociatedResources(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/destroy_with_associated_resources/retry',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_destroy_retryWithAssociatedResources',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * DELETE /v2/droplets/{droplet_id}/destroy_with_associated_resources/selective
     *
     * @return Response<null>
     */
    public function destroyWithAssociatedResourcesSelective(
        int $dropletId,
        SelectiveDestroyAssociatedResource|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/destroy_with_associated_resources/selective',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'droplets_destroy_withAssociatedResourcesSelective',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/destroy_with_associated_resources/status
     *
     * @return Response<array{'droplet'?: array{'id'?: string, 'name'?: string, 'destroyed_at'?: string, 'error_message'?: string}, 'resources'?: array{'reserved_ips'?: list<array<string, mixed>>, 'floating_ips'?: list<array<string, mixed>>, 'snapshots'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}, 'completed_at'?: string, 'failures'?: int}>
     */
    public function getDestroyAssociatedResourcesStatus(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplet'?: array{'id'?: string, 'name'?: string, 'destroyed_at'?: string, 'error_message'?: string}, 'resources'?: array{'reserved_ips'?: list<array<string, mixed>>, 'floating_ips'?: list<array<string, mixed>>, 'snapshots'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}, 'completed_at'?: string, 'failures'?: int}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/destroy_with_associated_resources/status',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_get_DestroyAssociatedResourcesStatus',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/firewalls
     *
     * @return Response<array{'firewalls'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listFirewalls(
        int $dropletId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'firewalls'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/firewalls',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_firewalls',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/kernels
     *
     * @return Response<array{'kernels'?: list<array<string, mixed>|null>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listKernels(
        int $dropletId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kernels'?: list<array<string, mixed>|null>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/kernels',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_kernels',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/neighbors
     *
     * @return Response<array{'droplets'?: list<array<string, mixed>>}>
     */
    public function listNeighbors(
        int $dropletId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'droplets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/neighbors',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_neighbors',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/snapshots
     *
     * @return Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listSnapshots(
        int $dropletId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshots'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/snapshots',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_snapshots',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/reports/droplet_neighbors_ids
     *
     * @return Response<array{'neighbor_ids'?: list<list<int>>}>
     */
    public function listNeighborsIds(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'neighbor_ids'?: list<list<int>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reports/droplet_neighbors_ids',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_neighborsIds',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/reports/droplet_pending_reclaim
     *
     * @return Response<array{'pending_reclaim'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listPendingReclaim(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'pending_reclaim'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/reports/droplet_pending_reclaim',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'droplets_list_pendingReclaim',
            [],
        );

        return $response;
    }
}
