<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class MicrovmImages
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/microvms/microvm_images
     *
     * @return Response<array{'microvm_images': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $category = null,
        ?string $arch = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm_images': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/microvm_images',
            ['page' => $page, 'per_page' => $perPage, 'category' => $category, 'arch' => $arch],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmImages_list',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/microvm_images/{slug}
     *
     * @return Response<array{'microvm_image': array{'slug': string, 'arch': string, 'version': string, 'published_at'?: string, 'versions'?: list<array<string, mixed>>, 'details': array<string, mixed>, 'create': array<string, mixed>}}>
     */
    public function get(
        string $slug,
        ?string $arch = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm_image': array{'slug': string, 'arch': string, 'version': string, 'published_at'?: string, 'versions'?: list<array<string, mixed>>, 'details': array<string, mixed>, 'create': array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/microvm_images/'.Transport::segment($slug),
            ['arch' => $arch],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmImages_get',
            ['slug' => $slug],
        );

        return $response;
    }
}
