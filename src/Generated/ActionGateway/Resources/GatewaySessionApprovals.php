<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\GatewaySessionApprovals\ApprovalDecision;

final readonly class GatewaySessionApprovals
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /approvals/session/{session_id}/{approval_id}
     *
     * @return Response<array{'id'?: string, 'status'?: string, 'expires_at'?: string}>
     */
    public function update(
        string $sessionId,
        string $approvalId,
        ApprovalDecision $body,
        ?string $xActorId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'status'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://actions.do-ai.run'.'/approvals/session/'.Transport::segment($sessionId).'/'.Transport::segment($approvalId),
            [],
            ['X-Actor-Id' => $xActorId],
            $body,
            $options,
            'application/json',
            true,
            'gatewaySessionApprovals_update',
            ['session_id' => $sessionId, 'approval_id' => $approvalId],
        );

        return $response;
    }
}
