<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Account
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/account
     *
     * @return Response<array{'account'?: array{'droplet_limit': int, 'floating_ip_limit': int, 'email': string, 'name'?: string, 'uuid': string, 'email_verified': bool, 'status': string, 'status_message': string, 'team'?: array<string, mixed>}}>
     */
    public function get(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'account'?: array{'droplet_limit': int, 'floating_ip_limit': int, 'email': string, 'name'?: string, 'uuid': string, 'email_verified': bool, 'status': string, 'status_message': string, 'team'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/account',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'account_get',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/account/resource_limits
     *
     * @param  list<string>|null  $resources
     * @return Response<array{'resource_limits'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listResourceLimits(
        ?array $resources = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource_limits'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/account/resource_limits',
            ['resources' => $resources, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'account_list_resource_limits',
            [],
        );

        return $response;
    }
}
