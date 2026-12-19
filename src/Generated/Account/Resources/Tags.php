<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Tags\TagsResource;

final readonly class Tags
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/tags
     *
     * @return Response<array{'tags'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tags'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/tags',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tags_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/tags
     *
     * @return Response<array{'tag'?: array{'name'?: string, 'resources'?: array<string, mixed>}}>
     */
    public function create(
        \WTroiano\DigitalOcean\Requests\Tags\Tags $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tag'?: array{'name'?: string, 'resources'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/tags',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'tags_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/tags/{tag_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $tagId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/tags/'.Transport::segment($tagId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tags_delete',
            ['tag_id' => $tagId],
        );

        return $response;
    }

    /**
     * GET /v2/tags/{tag_id}
     *
     * @return Response<array{'tag'?: array{'name'?: string, 'resources'?: array<string, mixed>}}>
     */
    public function get(
        string $tagId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tag'?: array{'name'?: string, 'resources'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/tags/'.Transport::segment($tagId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'tags_get',
            ['tag_id' => $tagId],
        );

        return $response;
    }

    /**
     * DELETE /v2/tags/{tag_id}/resources
     *
     * @return Response<null>
     */
    public function unassignResources(
        string $tagId,
        TagsResource $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/tags/'.Transport::segment($tagId).'/resources',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'tags_unassign_resources',
            ['tag_id' => $tagId],
        );

        return $response;
    }

    /**
     * POST /v2/tags/{tag_id}/resources
     *
     * @return Response<null>
     */
    public function assignResources(
        string $tagId,
        TagsResource $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/tags/'.Transport::segment($tagId).'/resources',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'tags_assign_resources',
            ['tag_id' => $tagId],
        );

        return $response;
    }
}
