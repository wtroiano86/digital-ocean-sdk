<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\MicrovmURLs\MicrovmUrlCreate;

final readonly class MicrovmURLs
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/microvms/{microvm_id}/urls
     *
     * @return Response<array{'url'?: array{'id'?: string, 'hostname'?: string, 'port'?: int, 'default'?: bool, 'status'?: string}}>
     */
    public function create(
        string $microvmId,
        MicrovmUrlCreate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'url'?: array{'id'?: string, 'hostname'?: string, 'port'?: int, 'default'?: bool, 'status'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/urls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvmURLs_create',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * DELETE /v2/microvms/{microvm_id}/urls/{url_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $microvmId,
        string $urlId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/urls/'.Transport::segment($urlId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmURLs_delete',
            ['microvm_id' => $microvmId, 'url_id' => $urlId],
        );

        return $response;
    }
}
