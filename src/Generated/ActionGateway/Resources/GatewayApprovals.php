<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\GatewayApprovals\ApprovalDecision;

final readonly class GatewayApprovals
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /approvals/{approval_id}
     *
     * @return Response<array{'id'?: string, 'status'?: string, 'expires_at'?: string}>
     */
    public function update(
        string $approvalId,
        ApprovalDecision $body,
        ?string $xSessionId = null,
        ?string $xEndpointId = null,
        ?string $xActorId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'status'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://actions.do-ai.run'.'/approvals/'.Transport::segment($approvalId),
            [],
            ['X-Session-Id' => $xSessionId, 'X-Endpoint-Id' => $xEndpointId, 'X-Actor-Id' => $xActorId],
            $body,
            $options,
            'application/json',
            true,
            'gatewayApprovals_update',
            ['approval_id' => $approvalId],
        );

        return $response;
    }
}
