<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\GatewayTools\InvokeToolsRequest;
use WTroiano\DigitalOcean\Requests\GatewayTools\SearchToolsRequest;

final readonly class GatewayTools
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /tools
     *
     * @return Response<array{'version'?: string, 'tools'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function list(
        ?string $xSessionId = null,
        ?string $xEndpointId = null,
        ?string $xActorId = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $ifNoneMatch = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'version'?: string, 'tools'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://actions.do-ai.run'.'/tools',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            ['X-Session-Id' => $xSessionId, 'X-Endpoint-Id' => $xEndpointId, 'X-Actor-Id' => $xActorId, 'If-None-Match' => $ifNoneMatch],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'gatewayTools_list',
            [],
        );

        return $response;
    }

    /**
     * POST /tools/invoke
     *
     * @return Response<array{'total_count'?: int, 'success_count'?: int, 'error_count'?: int, 'results'?: list<array<string, mixed>>}>
     */
    public function run(
        InvokeToolsRequest $body,
        ?string $xSessionId = null,
        ?string $xEndpointId = null,
        ?string $xActorId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'total_count'?: int, 'success_count'?: int, 'error_count'?: int, 'results'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://actions.do-ai.run'.'/tools/invoke',
            [],
            ['X-Session-Id' => $xSessionId, 'X-Endpoint-Id' => $xEndpointId, 'X-Actor-Id' => $xActorId],
            $body,
            $options,
            'application/json',
            true,
            'gatewayTools_run',
            [],
        );

        return $response;
    }

    /**
     * POST /tools/search
     *
     * @return Response<array{'status': string, 'output'?: array{'results'?: list<array<string, mixed>>}, 'error'?: array{'class'?: string, 'message'?: string, 'retriable'?: bool, 'recovery_hint'?: string}, 'call_id': string, '_meta'?: array{'cache'?: array<string, mixed>}}>
     */
    public function listSearch(
        SearchToolsRequest $body,
        ?string $xSessionId = null,
        ?string $xEndpointId = null,
        ?string $xActorId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'output'?: array{'results'?: list<array<string, mixed>>}, 'error'?: array{'class'?: string, 'message'?: string, 'retriable'?: bool, 'recovery_hint'?: string}, 'call_id': string, '_meta'?: array{'cache'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://actions.do-ai.run'.'/tools/search',
            [],
            ['X-Session-Id' => $xSessionId, 'X-Endpoint-Id' => $xEndpointId, 'X-Actor-Id' => $xActorId],
            $body,
            $options,
            'application/json',
            true,
            'gatewayTools_list_search',
            [],
        );

        return $response;
    }
}
