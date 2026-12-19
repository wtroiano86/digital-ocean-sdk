<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class PaymentMethods
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/payment_methods
     *
     * @return Response<array{'payment_methods'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'payment_methods'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/payment_methods',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'paymentMethods_list',
            [],
        );

        return $response;
    }
}
