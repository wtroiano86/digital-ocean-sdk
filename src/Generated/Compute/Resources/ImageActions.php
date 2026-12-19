<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ImageActions\ImageActionBase;
use WTroiano\DigitalOcean\Requests\ImageActions\ImageActionTransfer;

final readonly class ImageActions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/images/{image_id}/actions
     *
     * @return Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        int $imageId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'actions'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/actions',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'imageActions_list',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * POST /v2/images/{image_id}/actions
     *
     * @return Response<array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array{'name': string, 'slug': string, 'features': list<string>, 'available': bool, 'sizes': list<string>}, 'region_slug'?: string|null}>
     */
    public function post(
        int $imageId,
        ImageActionBase|ImageActionTransfer|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array{'name': string, 'slug': string, 'features': list<string>, 'available': bool, 'sizes': list<string>}, 'region_slug'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'imageActions_post',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * GET /v2/images/{image_id}/actions/{action_id}
     *
     * @return Response<array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array{'name': string, 'slug': string, 'features': list<string>, 'available': bool, 'sizes': list<string>}, 'region_slug'?: string|null}>
     */
    public function get(
        int $imageId,
        int $actionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int|null, 'resource_type'?: string, 'region'?: array{'name': string, 'slug': string, 'features': list<string>, 'available': bool, 'sizes': list<string>}, 'region_slug'?: string|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/actions/'.Transport::segment($actionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'imageActions_get',
            ['image_id' => $imageId, 'action_id' => $actionId],
        );

        return $response;
    }
}
