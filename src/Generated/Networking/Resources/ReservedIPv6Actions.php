<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\ReservedIPv6Actions\ReservedIpv6ActionAssign;
use WTroiano\DigitalOcean\Requests\ReservedIPv6Actions\ReservedIpv6ActionUnassign;

final readonly class ReservedIPv6Actions
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/reserved_ipv6/{reserved_ipv6}/actions
     *
     * @return Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string}}>
     */
    public function post(
        string $reservedIpv6,
        ReservedIpv6ActionUnassign|ReservedIpv6ActionAssign|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'action'?: array{'id'?: int, 'status'?: string, 'type'?: string, 'started_at'?: string, 'completed_at'?: string|null, 'resource_id'?: int, 'resource_type'?: string, 'region'?: array<string, mixed>, 'region_slug'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/reserved_ipv6/'.Transport::segment($reservedIpv6).'/actions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'reservedIPv6Actions_post',
            ['reserved_ipv6' => $reservedIpv6],
        );

        return $response;
    }
}
