<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Toolbelts\ToolbeltCreate;
use WTroiano\DigitalOcean\Requests\Toolbelts\ToolbeltTools;

final readonly class Toolbelts
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/toolbelts
     *
     * @param  'active'|'deprecated'|'all'|null  $status
     * @return Response<array{'toolbelts'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function list(
        ?string $status = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelts'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts',
            ['status' => $status, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/toolbelts
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function create(
        ToolbeltCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'toolbelts_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/toolbelts/search
     *
     * @param  'active'|'deprecated'|'all'|null  $status
     * @return Response<array{'toolbelts'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function listSearch(
        ?string $query = null,
        ?string $status = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelts'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/search',
            ['query' => $query, 'status' => $status, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_list_search',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/toolbelts/{name}
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function delete(
        string $name,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_delete',
            ['name' => $name],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/toolbelts/{name}
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}, 'tool_details'?: list<array<string, mixed>>, 'next_page_token'?: string}>
     */
    public function get(
        string $name,
        ?string $version = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?string $search = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}, 'tool_details'?: list<array<string, mixed>>, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name),
            ['version' => $version, 'page_size' => $pageSize, 'page_token' => $pageToken, 'search' => $search],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_get',
            ['name' => $name],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/toolbelts/{name}/providers
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}, 'providers'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listProviders(
        string $name,
        ?string $version = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $search = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}, 'providers'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name).'/providers',
            ['version' => $version, 'page' => $page, 'per_page' => $perPage, 'search' => $search],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_list_providers',
            ['name' => $name],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/toolbelts/{name}/providers/{provider}/tools
     *
     * @return Response<array{'tools'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listProviderTools(
        string $name,
        string $provider,
        ?string $version = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $search = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tools'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name).'/providers/'.Transport::segment($provider).'/tools',
            ['version' => $version, 'page' => $page, 'per_page' => $perPage, 'search' => $search],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'toolbelts_list_provider_tools',
            ['name' => $name, 'provider' => $provider],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/toolbelts/{name}/tools/add
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function addTools(
        string $name,
        ToolbeltTools $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name).'/tools/add',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'toolbelts_add_tools',
            ['name' => $name],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/toolbelts/{name}/tools/remove
     *
     * @return Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function deleteTools(
        string $name,
        ToolbeltTools $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'toolbelt'?: array{'name'?: string, 'version'?: string, 'display_name'?: string, 'description'?: string, 'tools'?: list<string>, 'status'?: string, 'reference'?: string, 'reference_latest'?: string, 'tool_count'?: int, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/toolbelts/'.Transport::segment($name).'/tools/remove',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'toolbelts_delete_tools',
            ['name' => $name],
        );

        return $response;
    }
}
