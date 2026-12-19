<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ByoipPrefixes\ByoipPrefixCreate;
use WTroiano\DigitalOcean\Requests\ByoipPrefixes\ByoipPrefixUpdate;

final readonly class ByoipPrefixes
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/byoip_prefixes
     *
     * @return Response<array{'byoip_prefixes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'byoip_prefixes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'byoipPrefixes_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/byoip_prefixes
     *
     * @return Response<array{'uuid'?: string, 'region'?: string, 'status'?: string}>
     */
    public function create(
        ByoipPrefixCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'uuid'?: string, 'region'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'byoipPrefixes_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/byoip_prefixes/{byoip_prefix_uuid}
     *
     * @return Response<null>
     */
    public function delete(
        string $byoipPrefixUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes/'.Transport::segment($byoipPrefixUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'byoipPrefixes_delete',
            ['byoip_prefix_uuid' => $byoipPrefixUuid],
        );

        return $response;
    }

    /**
     * GET /v2/byoip_prefixes/{byoip_prefix_uuid}
     *
     * @return Response<array{'byoip_prefix'?: array{'uuid'?: string, 'name'?: string, 'prefix'?: string, 'status'?: string, 'region'?: string, 'validations'?: list<array<string, mixed>>, 'failure_reason'?: string, 'locked'?: bool, 'advertised'?: bool, 'project_id'?: string}}>
     */
    public function get(
        string $byoipPrefixUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'byoip_prefix'?: array{'uuid'?: string, 'name'?: string, 'prefix'?: string, 'status'?: string, 'region'?: string, 'validations'?: list<array<string, mixed>>, 'failure_reason'?: string, 'locked'?: bool, 'advertised'?: bool, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes/'.Transport::segment($byoipPrefixUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'byoipPrefixes_get',
            ['byoip_prefix_uuid' => $byoipPrefixUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/byoip_prefixes/{byoip_prefix_uuid}
     *
     * @return Response<array{'byoip_prefix'?: array{'uuid'?: string, 'name'?: string, 'prefix'?: string, 'status'?: string, 'region'?: string, 'validations'?: list<array<string, mixed>>, 'failure_reason'?: string, 'locked'?: bool, 'advertised'?: bool, 'project_id'?: string}}>
     */
    public function patch(
        string $byoipPrefixUuid,
        ByoipPrefixUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'byoip_prefix'?: array{'uuid'?: string, 'name'?: string, 'prefix'?: string, 'status'?: string, 'region'?: string, 'validations'?: list<array<string, mixed>>, 'failure_reason'?: string, 'locked'?: bool, 'advertised'?: bool, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes/'.Transport::segment($byoipPrefixUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'byoipPrefixes_patch',
            ['byoip_prefix_uuid' => $byoipPrefixUuid],
        );

        return $response;
    }

    /**
     * GET /v2/byoip_prefixes/{byoip_prefix_uuid}/ips
     *
     * @return Response<array{'ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listResources(
        string $byoipPrefixUuid,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ips'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/byoip_prefixes/'.Transport::segment($byoipPrefixUuid).'/ips',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'byoipPrefixes_list_resources',
            ['byoip_prefix_uuid' => $byoipPrefixUuid],
        );

        return $response;
    }
}
