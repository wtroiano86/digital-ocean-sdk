<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Wallets
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/wallets
     *
     * @return Response<array{'account_prepaid_balance'?: string, 'trial_credit'?: array{'balance'?: string, 'expires_at'?: string}, 'wallets'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'account_prepaid_balance'?: string, 'trial_credit'?: array{'balance'?: string, 'expires_at'?: string}, 'wallets'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/wallets',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'wallets_list',
            [],
        );

        return $response;
    }
}
