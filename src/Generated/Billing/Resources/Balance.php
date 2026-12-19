<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Balance
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/customers/my/balance
     *
     * @return Response<array{'month_to_date_balance'?: string, 'account_balance'?: string, 'month_to_date_usage'?: string, 'generated_at'?: string}>
     */
    public function get(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'month_to_date_balance'?: string, 'account_balance'?: string, 'month_to_date_usage'?: string, 'generated_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/balance',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'balance_get',
            [],
        );

        return $response;
    }
}
