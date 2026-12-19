<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletAction;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionChangeBackupPolicy;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionChangeKernel;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionEnableBackups;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionRebuild;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionRename;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionResize;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionRestore;
use WTroiano\DigitalOcean\Requests\DropletActions\DropletActionSnapshot;

final readonly class DropletActions
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/droplets/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>}>
     */
    public function postByTag(
        DropletAction|DropletActionSnapshot|Omitted $body = Omitted::Value,
        ?string $tagName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/droplets/actions',
            ['tag_name' => $tagName],
            [],
            $body,
            $options,
            'application/json',
            true,
            'dropletActions_post_byTag',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        int $dropletId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/actions',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dropletActions_list',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * POST /v2/droplets/{droplet_id}/actions
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function post(
        int $dropletId,
        DropletAction|DropletActionEnableBackups|DropletActionChangeBackupPolicy|DropletActionRestore|DropletActionResize|DropletActionRebuild|DropletActionRename|DropletActionChangeKernel|DropletActionSnapshot|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'dropletActions_post',
            ['droplet_id' => $dropletId],
        );

        return $response;
    }

    /**
     * GET /v2/droplets/{droplet_id}/actions/{action_id}
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}>
     */
    public function get(
        int $dropletId,
        int $actionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/droplets/'.Transport::segment($dropletId).'/actions/'.Transport::segment($actionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dropletActions_get',
            ['droplet_id' => $dropletId, 'action_id' => $actionId],
        );

        return $response;
    }
}
