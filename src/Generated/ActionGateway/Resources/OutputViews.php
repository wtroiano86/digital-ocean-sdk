<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\OutputViews\OutputViewCreate;
use WTroiano\DigitalOcean\Requests\OutputViews\OutputViewPreview;

final readonly class OutputViews
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/action-gateway/output-views
     *
     * @return Response<array{'views'?: list<array<string, mixed>>, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'next_page_token'?: string}>
     */
    public function list(
        ?string $tool = null,
        ?string $toolId = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'views'?: list<array<string, mixed>>, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'next_page_token'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/output-views',
            ['tool' => $tool, 'tool_id' => $toolId, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'outputViews_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/output-views
     *
     * @return Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}>
     */
    public function create(
        OutputViewCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/output-views',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'outputViews_create',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/action-gateway/output-views/preview
     *
     * @return Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}>
     */
    public function validate(
        OutputViewPreview $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/action-gateway/output-views/preview',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'outputViews_validate',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/action-gateway/output-views/{view_id}
     *
     * @return Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}>
     */
    public function delete(
        string $viewId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/action-gateway/output-views/'.Transport::segment($viewId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'outputViews_delete',
            ['view_id' => $viewId],
        );

        return $response;
    }

    /**
     * GET /v2/action-gateway/output-views/{view_id}
     *
     * @return Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}>
     */
    public function get(
        string $viewId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'view'?: array{'view_id'?: string, 'tool_id'?: string, 'tool'?: string, 'version'?: string, 'team_id'?: string, 'name'?: string, 'description'?: string, 'kind'?: string, 'fields'?: list<string>, 'output_schema'?: array<string, mixed>|null, 'audit'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/action-gateway/output-views/'.Transport::segment($viewId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'outputViews_get',
            ['view_id' => $viewId],
        );

        return $response;
    }
}
