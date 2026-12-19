<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class BillingInsights
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/insights/{start_date}/{end_date}
     *
     * @return Response<array{'data_points': list<array<string, mixed>>, 'total_items': int, 'total_pages': int, 'current_page': int}>
     */
    public function list(
        string $startDate,
        string $endDate,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data_points': list<array<string, mixed>>, 'total_items': int, 'total_pages': int, 'current_page': int}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/insights/'.Transport::segment($startDate).'/'.Transport::segment($endDate),
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'billingInsights_list',
            ['start_date' => $startDate, 'end_date' => $endDate],
        );

        return $response;
    }
}
