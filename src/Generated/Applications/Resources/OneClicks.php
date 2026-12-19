<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\OneClicks\OneClicksCreate;

final readonly class OneClicks
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/1-clicks
     *
     * @param  'droplet'|'kubernetes'|null  $type
     * @return Response<array{'1_clicks'?: list<array<string, mixed>>}>
     */
    public function list(
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'1_clicks'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/1-clicks',
            ['type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'oneClicks_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/1-clicks/kubernetes
     *
     * @return Response<array{'message'?: string}>
     */
    public function installKubernetes(
        OneClicksCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'message'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/1-clicks/kubernetes',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'oneClicks_install_kubernetes',
            [],
        );

        return $response;
    }
}
