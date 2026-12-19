<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Tools
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/tools
     *
     * @return Response<array{'version'?: string, 'tools'?: list<array<string, mixed>>, 'definitions'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function list(
        ?string $toolkitId = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'version'?: string, 'tools'?: list<array<string, mixed>>, 'definitions'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools',
            ['toolkit_id' => $toolkitId, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/health
     *
     * @param  'HEALTH_WINDOW_ONE_HOUR'|'HEALTH_WINDOW_TWENTY_FOUR_HOURS'|'HEALTH_WINDOW_SEVEN_DAYS'|'HEALTH_WINDOW_THIRTY_DAYS'|null  $window
     * @return Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'tools'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listHealth(
        ?string $provider = null,
        ?string $window = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'tools'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/health',
            ['provider' => $provider, 'window' => $window, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_health',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/health/providers
     *
     * @param  'HEALTH_WINDOW_ONE_HOUR'|'HEALTH_WINDOW_TWENTY_FOUR_HOURS'|'HEALTH_WINDOW_SEVEN_DAYS'|'HEALTH_WINDOW_THIRTY_DAYS'|null  $window
     * @return Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'providers'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listHealthProviders(
        ?string $provider = null,
        ?string $window = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'providers'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/health/providers',
            ['provider' => $provider, 'window' => $window, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_health_providers',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/health/tools/{tool_slug}
     *
     * @param  'HEALTH_WINDOW_ONE_HOUR'|'HEALTH_WINDOW_TWENTY_FOUR_HOURS'|'HEALTH_WINDOW_SEVEN_DAYS'|'HEALTH_WINDOW_THIRTY_DAYS'|null  $window
     * @return Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'tool'?: array{'tool_slug'?: string, 'provider'?: string, 'health'?: array<string, mixed>}, 'history'?: array<string, mixed>|null}>
     */
    public function getHealth(
        string $toolSlug,
        ?string $window = null,
        ?bool $includeHistory = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'snapshot'?: array{'measured_at'?: string|null, 'window'?: string, 'stale'?: bool}, 'tool'?: array{'tool_slug'?: string, 'provider'?: string, 'health'?: array<string, mixed>}, 'history'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/health/tools/'.Transport::segment($toolSlug),
            ['window' => $window, 'include_history' => $includeHistory],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_get_health',
            ['tool_slug' => $toolSlug],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/providers
     *
     * @param  'featured'|null  $sort
     * @return Response<array{'providers'?: list<array<string, mixed>>}>
     */
    public function listProviders(
        ?string $sort = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'providers'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/providers',
            ['sort' => $sort],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_providers',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/providers/search
     *
     * @return Response<array{'providers'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSearchProviders(
        ?string $query = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'providers'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/providers/search',
            ['query' => $query, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_search_providers',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/search
     *
     * @param  list<string>|null  $provider
     * @return Response<array{'tools'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSearch(
        ?string $query = null,
        ?array $provider = null,
        ?string $toolbelt = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tools'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/search',
            ['query' => $query, 'provider' => $provider, 'toolbelt' => $toolbelt, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_search',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/toolkits
     *
     * @param  'featured'|null  $sort
     * @return Response<array{'version'?: string, 'toolkits'?: list<array<string, mixed>>}>
     */
    public function listToolkits(
        ?string $sort = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'version'?: string, 'toolkits'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/toolkits',
            ['sort' => $sort],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_toolkits',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/tools/{tool_slug}/versions
     *
     * @return Response<array{'versions'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listVersions(
        string $toolSlug,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'versions'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/tools/'.Transport::segment($toolSlug).'/versions',
            ['page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tools_list_versions',
            ['tool_slug' => $toolSlug],
        );

        return $response;
    }
}
