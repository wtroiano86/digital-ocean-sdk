<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ActorLimits\ClearActorLimits;
use WTroiano\DigitalOcean\Requests\ActorLimits\SetActorLimits;

final readonly class ActorLimits
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/actors/{actor_id}/limits
     *
     * @return Response<array{'configured_limits'?: list<array<string, mixed>>, 'effective_limits'?: array{'web_search_requests_per_minute'?: string, 'web_fetch_requests_per_minute'?: string, 'native_tool_calls_requests_per_minute'?: string, 'non_native_tool_calls_requests_per_minute'?: string, 'brightdata_web_tools_requests_per_minute'?: string}}>
     */
    public function get(
        string $actorId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'configured_limits'?: list<array<string, mixed>>, 'effective_limits'?: array{'web_search_requests_per_minute'?: string, 'web_fetch_requests_per_minute'?: string, 'native_tool_calls_requests_per_minute'?: string, 'non_native_tool_calls_requests_per_minute'?: string, 'brightdata_web_tools_requests_per_minute'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/actors/'.Transport::segment($actorId).'/limits',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'actorLimits_get',
            ['actor_id' => $actorId],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/actors/{actor_id}/limits:clear
     *
     * @return Response<array<string, mixed>>
     */
    public function delete(
        string $actorId,
        ClearActorLimits $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/actors/'.Transport::segment($actorId).'/limits:clear',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'actorLimits_delete',
            ['actor_id' => $actorId],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/actors/{actor_id}/limits:set
     *
     * @return Response<array<string, mixed>>
     */
    public function update(
        string $actorId,
        SetActorLimits $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/actors/'.Transport::segment($actorId).'/limits:set',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'actorLimits_update',
            ['actor_id' => $actorId],
        );

        return $response;
    }
}
