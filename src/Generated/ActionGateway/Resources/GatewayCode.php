<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\GatewayCode\ExecuteCodeRequest;

final readonly class GatewayCode
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /code/execute
     *
     * @return Response<array{'status': string, 'output'?: array{'stdout'?: string, 'stderr'?: string, 'exit_code'?: int}, 'error'?: array{'class'?: string, 'message'?: string, 'retriable'?: bool, 'recovery_hint'?: string}, 'call_id': string, '_meta'?: array{'cache'?: array<string, mixed>}}>
     */
    public function run(
        ExecuteCodeRequest $body,
        ?string $xSessionId = null,
        ?string $xEndpointId = null,
        ?string $xActorId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'output'?: array{'stdout'?: string, 'stderr'?: string, 'exit_code'?: int}, 'error'?: array{'class'?: string, 'message'?: string, 'retriable'?: bool, 'recovery_hint'?: string}, 'call_id': string, '_meta'?: array{'cache'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://actions.do-ai.run'.'/code/execute',
            [],
            ['X-Session-Id' => $xSessionId, 'X-Endpoint-Id' => $xEndpointId, 'X-Actor-Id' => $xActorId],
            $body,
            $options,
            'application/json',
            true,
            'gatewayCode_run',
            [],
        );

        return $response;
    }
}
