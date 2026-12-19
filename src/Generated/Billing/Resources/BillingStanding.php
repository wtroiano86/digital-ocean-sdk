<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class BillingStanding
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/standing
     *
     * @return Response<array{'standing'?: array{'status'?: string, 'message'?: string, 'min_payment_required'?: string, 'has_payment_method'?: bool}}>
     */
    public function get(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'standing'?: array{'status'?: string, 'message'?: string, 'min_payment_required'?: string, 'has_payment_method'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/standing',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'billingStanding_get',
            [],
        );

        return $response;
    }
}
