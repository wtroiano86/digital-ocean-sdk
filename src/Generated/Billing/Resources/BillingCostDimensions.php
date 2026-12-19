<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class BillingCostDimensions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/costs/dimensions/{type}
     *
     * @param  'products'|'tags'|'projects'|'models'|'token_types'|'model_access_keys'  $type
     * @return Response<array{'type'?: string, 'values'?: list<string>}>
     */
    public function list(
        string $type,
        string $startDate,
        string $endDate,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'type'?: string, 'values'?: list<string>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/costs/dimensions/'.Transport::segment($type),
            ['start_date' => $startDate, 'end_date' => $endDate],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'billingCostDimensions_list',
            ['type' => $type],
        );

        return $response;
    }
}
