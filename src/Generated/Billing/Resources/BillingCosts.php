<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class BillingCosts
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/costs
     *
     * @param  'daily'|'weekly'|'monthly'|'yearly'|null  $granularity
     * @param  'product'|'tag'|'project'|'model'|'token_type'|'model_access_key'|null  $groupBy
     * @param  list<string>|null  $filter
     * @return Response<array{'periods'?: list<array<string, mixed>>}>
     */
    public function list(
        string $startDate,
        string $endDate,
        ?string $granularity = null,
        ?string $groupBy = null,
        ?array $filter = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'periods'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/costs',
            ['start_date' => $startDate, 'end_date' => $endDate, 'granularity' => $granularity, 'group_by' => $groupBy, 'filter' => $filter],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'billingCosts_list',
            [],
        );

        return $response;
    }
}
