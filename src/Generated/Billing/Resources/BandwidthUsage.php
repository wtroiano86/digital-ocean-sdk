<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class BandwidthUsage
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/bandwidth_usage
     *
     * @return Response<array{'current'?: array{'billing_period'?: string, 'quota_gb'?: string, 'projected_quota_gb'?: string, 'usage_gb'?: string, 'as_of'?: string, 'updated_at'?: string}, 'previous'?: array{'billing_period'?: string, 'quota_gb'?: string, 'projected_quota_gb'?: string, 'usage_gb'?: string, 'as_of'?: string, 'updated_at'?: string}}>
     */
    public function get(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'current'?: array{'billing_period'?: string, 'quota_gb'?: string, 'projected_quota_gb'?: string, 'usage_gb'?: string, 'as_of'?: string, 'updated_at'?: string}, 'previous'?: array{'billing_period'?: string, 'quota_gb'?: string, 'projected_quota_gb'?: string, 'usage_gb'?: string, 'as_of'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/bandwidth_usage',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'bandwidthUsage_get',
            [],
        );

        return $response;
    }
}
