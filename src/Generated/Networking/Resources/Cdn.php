<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Cdn\CdnEndpoint;
use WTroiano\DigitalOcean\Requests\Cdn\PurgeCache;
use WTroiano\DigitalOcean\Requests\Cdn\UpdateEndpoint;

final readonly class Cdn
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/cdn/endpoints
     *
     * @return Response<array{'endpoints'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listEndpoints(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoints'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'cdn_list_endpoints',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/cdn/endpoints
     *
     * @return Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}>
     */
    public function createEndpoint(
        CdnEndpoint $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'cdn_create_endpoint',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/cdn/endpoints/{cdn_id}
     *
     * @return Response<null>
     */
    public function deleteEndpoint(
        string $cdnId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints/'.Transport::segment($cdnId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'cdn_delete_endpoint',
            ['cdn_id' => $cdnId],
        );

        return $response;
    }

    /**
     * GET /v2/cdn/endpoints/{cdn_id}
     *
     * @return Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}>
     */
    public function getEndpoint(
        string $cdnId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints/'.Transport::segment($cdnId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'cdn_get_endpoint',
            ['cdn_id' => $cdnId],
        );

        return $response;
    }

    /**
     * PUT /v2/cdn/endpoints/{cdn_id}
     *
     * @return Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}>
     */
    public function updateEndpoints(
        string $cdnId,
        UpdateEndpoint $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'endpoint'?: array{'id'?: string, 'origin': string, 'endpoint'?: string, 'ttl'?: int, 'certificate_id'?: string, 'custom_domain'?: string, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints/'.Transport::segment($cdnId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'cdn_update_endpoints',
            ['cdn_id' => $cdnId],
        );

        return $response;
    }

    /**
     * DELETE /v2/cdn/endpoints/{cdn_id}/cache
     *
     * @return Response<null>
     */
    public function purgeCache(
        string $cdnId,
        PurgeCache $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/cdn/endpoints/'.Transport::segment($cdnId).'/cache',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'cdn_purge_cache',
            ['cdn_id' => $cdnId],
        );

        return $response;
    }
}
