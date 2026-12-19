<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class MicrovmImageCategories
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/microvms/microvm_image_categories
     *
     * @return Response<array{'categories': list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'categories': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/microvm_image_categories',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmImageCategories_list',
            [],
        );

        return $response;
    }
}
