<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Images\ImageNewCustom;
use WTroiano\DigitalOcean\Requests\Images\ImagesPostAccountTransferAccept;
use WTroiano\DigitalOcean\Requests\Images\ImagesPostAccountTransferCancel;
use WTroiano\DigitalOcean\Requests\Images\ImagesPostAccountTransferCreate0;
use WTroiano\DigitalOcean\Requests\Images\ImagesPostAccountTransferCreate1;
use WTroiano\DigitalOcean\Requests\Images\ImagesPostAccountTransferDecline;
use WTroiano\DigitalOcean\Requests\Images\ImageUpdate;

final readonly class Images
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/images
     *
     * @param  'application'|'distribution'|null  $type
     * @return Response<array{'images': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?string $type = null,
        ?bool $private = null,
        ?string $tagName = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'images': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/images',
            ['type' => $type, 'private' => $private, 'tag_name' => $tagName, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'images_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/images
     *
     * @return Response<array{'image'?: array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}>
     */
    public function createCustom(
        ImageNewCustom $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'image'?: array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_create_custom',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/images/{image_id}
     *
     * @return Response<null>
     */
    public function delete(
        int $imageId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'images_delete',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * GET /v2/images/{image_id}
     *
     * @return Response<array{'image': array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}>
     */
    public function get(
        int|string $imageId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'image': array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'images_get',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * PUT /v2/images/{image_id}
     *
     * @return Response<array{'image': array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}>
     */
    public function update(
        int $imageId,
        ImageUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'image': array{'id'?: int, 'name'?: string, 'type'?: string, 'distribution'?: string, 'slug'?: string|null, 'public'?: bool, 'regions'?: list<string>, 'created_at'?: string, 'min_disk_size'?: int|null, 'size_gigabytes'?: float|null, 'description'?: string, 'tags'?: list<mixed>|null, 'status'?: string, 'error_message'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_update',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * POST /v2/images/{image_id}/account_transfer
     *
     * @return Response<array{'transfer_id'?: int}>
     */
    public function postAccountTransferCreate(
        int $imageId,
        ImagesPostAccountTransferCreate0|ImagesPostAccountTransferCreate1 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'transfer_id'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/account_transfer',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_post_account_transfer_create',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * POST /v2/images/{image_id}/account_transfer/accept
     *
     * @return Response<null>
     */
    public function postAccountTransferAccept(
        int $imageId,
        ImagesPostAccountTransferAccept $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/account_transfer/accept',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_post_account_transfer_accept',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * POST /v2/images/{image_id}/account_transfer/cancel
     *
     * @return Response<null>
     */
    public function postAccountTransferCancel(
        int $imageId,
        ImagesPostAccountTransferCancel $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/account_transfer/cancel',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_post_account_transfer_cancel',
            ['image_id' => $imageId],
        );

        return $response;
    }

    /**
     * POST /v2/images/{image_id}/account_transfer/decline
     *
     * @return Response<null>
     */
    public function postAccountTransferDecline(
        int $imageId,
        ImagesPostAccountTransferDecline $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/images/'.Transport::segment($imageId).'/account_transfer/decline',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'images_post_account_transfer_decline',
            ['image_id' => $imageId],
        );

        return $response;
    }
}
